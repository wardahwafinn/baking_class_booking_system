@extends('layouts.app')

@section('title', 'Edit Session')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Edit session</h1>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.schedules._form')
                    <button type="submit" class="btn btn-primary">Update session</button>
                    <a href="{{ route('admin.schedules.index', ['month' => $schedule->class_date->format('Y-m')]) }}"
                       class="btn btn-link">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
