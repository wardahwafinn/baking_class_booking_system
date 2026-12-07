@extends('layouts.app')

@section('title', 'Edit Class')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Edit: {{ $bakingClass->name }}</h1>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.classes.update', $bakingClass) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.classes._form')
                    <button type="submit" class="btn btn-primary">Update class</button>
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-link">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection