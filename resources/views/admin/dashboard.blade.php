@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="h3 mb-3">Admin Dashboard</h1>
<p>Welcome, {{ auth()->user()->name }}. Class management arrives in the next phase.</p>
@endsection