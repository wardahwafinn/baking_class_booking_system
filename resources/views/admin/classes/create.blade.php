@extends('layouts.app')

@section('title', 'Add Class')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Add a baking class</h1>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.classes.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('admin.classes._form')
                    <button type="submit" class="btn btn-primary">Save class</button>
                    <a href="{{ route('admin.classes.index') }}" class="btn btn-link">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection