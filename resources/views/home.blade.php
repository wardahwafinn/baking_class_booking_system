@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3 text-center">
    <h1 class="display-5 fw-bold">Bake something new this month</h1>
    <p class="lead">Hands-on baking classes, from fresh cream cakes to Paris Brest.
        See what's on and book your seat in minutes.</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create an account</a>
    @endguest
</div>
@endsection