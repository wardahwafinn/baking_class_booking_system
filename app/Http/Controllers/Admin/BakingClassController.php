<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BakingClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BakingClassController extends Controller
{
    // READ: list classes, with search and category filter
    public function index(Request $request)
    {
        $classes = BakingClass::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('search') . '%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->input('category'));
            })
            ->withCount('schedules')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.classes.index', [
            'classes' => $classes,
            'categories' => BakingClass::CATEGORIES,
        ]);
    }

    // CREATE (1): show the empty form
    public function create()
    {
        return view('admin.classes.create', [
            'bakingClass' => new BakingClass(),
            'categories' => BakingClass::CATEGORIES,
        ]);
    }

    // CREATE (2): validate, save the photo, save the class
    public function store(Request $request)
    {
        $validated = $this->validateClass($request);
        $validated['is_new'] = $request->boolean('is_new');
        $validated['image'] = $request->file('image')->store('classes', 'public');

        BakingClass::create($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class "' . $validated['name'] . '" was created.');
    }

    // READ: one class and its upcoming sessions
    public function show(BakingClass $bakingClass)
    {
        $upcoming = $bakingClass->schedules()
            ->whereDate('class_date', '>=', today())
            ->orderBy('class_date')
            ->orderBy('slot')
            ->get();

        return view('admin.classes.show', compact('bakingClass', 'upcoming'));
    }

    // UPDATE (1): show the form filled with current data
    public function edit(BakingClass $bakingClass)
    {
        return view('admin.classes.edit', [
            'bakingClass' => $bakingClass,
            'categories' => BakingClass::CATEGORIES,
        ]);
    }

    // UPDATE (2): validate and save changes
    public function update(Request $request, BakingClass $bakingClass)
    {
        $validated = $this->validateClass($request, $bakingClass);
        $validated['is_new'] = $request->boolean('is_new');

        // Keep the old photo unless a new one was uploaded
        unset($validated['image']);
        if ($request->hasFile('image')) {
            if ($bakingClass->image) {
                Storage::disk('public')->delete($bakingClass->image);
            }
            $validated['image'] = $request->file('image')->store('classes', 'public');
        }

        $bakingClass->update($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class "' . $bakingClass->name . '" was updated.');
    }

    // DELETE: blocked if the class still has sessions
    public function destroy(BakingClass $bakingClass)
    {
        if ($bakingClass->schedules()->exists()) {
            return back()->with('error', 'Cannot delete "' . $bakingClass->name
                . '" because it still has scheduled sessions.');
        }

        if ($bakingClass->image) {
            Storage::disk('public')->delete($bakingClass->image);
        }

        $bakingClass->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class "' . $bakingClass->name . '" was deleted.');
    }

    // Validation rules shared by store() and update()
    private function validateClass(Request $request, ?BakingClass $bakingClass = null): array
    {
        $isCreating = $bakingClass === null;

        return $request->validate([
            'name' => ['required', 'string', 'max:100',
                Rule::unique('baking_classes', 'name')->ignore($bakingClass?->id)],
            'category' => ['required', Rule::in(BakingClass::CATEGORIES)],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999.99'],
            'image' => [$isCreating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_new' => ['nullable', 'boolean'],
        ]);
    }
}