<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BakingClass;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    // READ: all sessions in one month, e.g. /admin/schedules?month=2026-12
    public function index(Request $request)
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->filled('month')
            ? Carbon::parse($request->input('month') . '-01')
            : now()->startOfMonth();

        $schedules = Schedule::with('bakingClass')
            // booked seats for every session in ONE query (instead of one query per row)
            ->withSum(['bookings as booked_seats' => function ($query) {
                $query->whereIn('status', ['pending', 'confirmed']);
            }], 'pax')
            ->whereBetween('class_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('class_date')
            ->orderBy('slot')
            ->orderBy('station')
            ->get();

        return view('admin.schedules.index', compact('schedules', 'month'));
    }

    // CREATE (1)
    public function create()
    {
        return view('admin.schedules.create', $this->formData(new Schedule(['capacity' => 10])));
    }

    // CREATE (2)
    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        $schedule = Schedule::create($validated);

        return redirect()->route('admin.schedules.index', ['month' => $schedule->class_date->format('Y-m')])
            ->with('success', 'Session added for ' . $schedule->class_date->format('d M Y') . '.');
    }

    // UPDATE (1)
    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', $this->formData($schedule));
    }

    // UPDATE (2)
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $this->validateSchedule($request, $schedule);
        $booked = $schedule->bookedSeats();

        if ($validated['capacity'] < $booked) {
            return back()->withInput()->withErrors([
                'capacity' => "Capacity cannot be lower than the {$booked} seats already booked.",
            ]);
        }

        $schedule->fill($validated);

        // Once customers have booked, the class, date and time must not change under them
        if ($booked > 0 && $schedule->isDirty(['baking_class_id', 'class_date', 'slot', 'station'])) {
            return back()->withInput()
                ->with('error', 'This session already has bookings, so only its capacity can be changed.');
        }

        $schedule->save();

        return redirect()->route('admin.schedules.index', ['month' => $schedule->class_date->format('Y-m')])
            ->with('success', 'Session updated.');
    }

    // DELETE: blocked if anyone has booked this session
    public function destroy(Schedule $schedule)
    {
        if ($schedule->bookings()->exists()) {
            return back()->with('error', 'Cannot delete this session because it has bookings.');
        }

        $month = $schedule->class_date->format('Y-m');
        $schedule->delete();

        return redirect()->route('admin.schedules.index', ['month' => $month])
            ->with('success', 'Session deleted.');
    }

    // Data needed by the create and edit forms
    private function formData(Schedule $schedule): array
    {
        return [
            'schedule' => $schedule,
            'classes' => BakingClass::orderBy('name')->get(),
            'slots' => Schedule::SLOTS,
            'stations' => Schedule::STATIONS,
        ];
    }

    private function validateSchedule(Request $request, ?Schedule $schedule = null): array
    {
        return $request->validate([
            'baking_class_id' => ['required', 'exists:baking_classes,id'],
            'class_date' => ['required', 'date', 'after_or_equal:today'],
            'slot' => ['required', Rule::in(array_keys(Schedule::SLOTS))],
            'station' => [
                'required',
                Rule::in(Schedule::STATIONS),
                // a station can only hold one class per slot per day
                Rule::unique('schedules')
                    ->where('class_date', $request->input('class_date'))
                    ->where('slot', $request->input('slot'))
                    ->ignore($schedule?->id),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'station.unique' => 'This station is already taken for that date and time slot.',
            'class_date.after_or_equal' => 'Sessions can only be scheduled from today onwards.',
        ]);
    }
}