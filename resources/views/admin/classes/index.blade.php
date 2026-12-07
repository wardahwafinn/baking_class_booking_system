@extends('layouts.app')

@section('title', 'Manage Classes')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Baking Classes</h1>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">+ Add class</a>
</div>

{{-- Search and filter --}}
<form method="GET" action="{{ route('admin.classes.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-6">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
               placeholder="Search by class name">
    </div>
    <div class="col-8 col-md-4">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-md-2 d-grid">
        <button type="submit" class="btn btn-outline-primary">Filter</button>
    </div>
</form>

@if ($classes->isEmpty())
    <div class="alert alert-info">No classes found.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th class="text-end">Price (RM)</th>
                    <th class="text-center">Sessions</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classes as $class)
                    <tr>
                        <td>
                            <img src="{{ $class->imageUrl() }}" alt="{{ $class->name }}"
                                 class="rounded" width="64" height="48" style="object-fit: cover;">
                        </td>
                        <td>
                            {{ $class->name }}
                            @if ($class->is_new) <span class="badge text-bg-danger">NEW</span> @endif
                        </td>
                        <td>{{ $class->category }}</td>
                        <td class="text-end">{{ number_format($class->price, 2) }}</td>
                        <td class="text-center">{{ $class->schedules_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this class?');">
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

    {{ $classes->links() }}
@endif
@endsection