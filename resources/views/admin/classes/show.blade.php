@extends('layouts.app')

@section('title', $bakingClass->name)

@section('content')
<a href="{{ route('admin.classes.index') }}" class="btn btn-link px-0 mb-2">&larr; Back to classes</a>

<div class="row g-4">
    <div class="col-md-5">
        <img src="{{ $bakingClass->imageUrl() }}" alt="{{ $bakingClass->name }}" class="img-fluid rounded shadow-sm">
    </div>
    <div class="col-md-7">
        <span class="badge text-bg-secondary">{{ $bakingClass->category }}</span>
        @if ($bakingClass->is_new) <span class="badge text-bg-danger">NEW</span> @endif
        <h1 class="h3 mt-2">{{ $bakingClass->name }}</h1>
        <p class="fs-5 fw-semibold">RM {{ number_format($bakingClass->price, 2) }} per seat</p>
        <p>{{ $bakingClass->description }}</p>
        <a href="{{ route('admin.classes.edit', $bakingClass) }}" class="btn btn-primary">Edit class</a>
    </div>
</div>

<h2 class="h5 mt-5 mb-3">Upcoming sessions ({{ $upcoming->count() }})</h2>
@if ($upcoming->isEmpty())
    <p class="text-muted">No upcoming sessions for this class.</p>
@else
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr><th>Date</th><th>Time</th><th>Station</th><th class="text-center">Seats left</th></tr>
            </thead>
            <tbody>
                @foreach ($upcoming as $schedule)
                    <tr>
                        <td>{{ $schedule->class_date->format('D, d M Y') }}</td>
                        <td>{{ $schedule->timeLabel() }}</td>
                        <td>{{ $schedule->station }}</td>
                        <td class="text-center">{{ $schedule->seatsLeft() }} / {{ $schedule->capacity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection