@extends('layouts.app')

@section('title', 'Add Session')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Add a class session</h1>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.schedules.store') }}">
                    @csrf
                    @include('admin.schedules._form')
                    <button type="submit" class="btn btn-primary">Save session</button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-link">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection