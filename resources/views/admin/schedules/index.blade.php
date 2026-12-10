@extends('layouts.app')

@section('title', 'Schedule')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Class Schedule</h1>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">+ Add session</a>
</div>

{{-- Month navigation --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.schedules.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}"
       class="btn btn-outline-secondary btn-sm">&larr; Prev</a>
    <h2 class="h5 mb-0">{{ $month->format('F Y') }}</h2>
    <a href="{{ route('admin.schedules.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}"
       class="btn btn-outline-secondary btn-sm">Next &rarr;</a>
</div>

@if ($schedules->isEmpty())
    <div class="alert alert-info">No sessions scheduled for {{ $month->format('F Y') }}.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th class="text-center">Station</th>
                    <th>Class</th>
                    <th class="text-center">Booked</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $schedule)
                    <tr>
                        <td class="text-nowrap">{{ $schedule->class_date->format('D, d M') }}</td>
                        <td class="text-nowrap">{{ $schedule->timeLabel() }}</td>
                        <td class="text-center">{{ $schedule->station }}</td>
                        <td>{{ $schedule->bakingClass->name }}</td>
                        <td class="text-center">{{ (int) $schedule->booked_seats }} / {{ $schedule->capacity }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this session?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection