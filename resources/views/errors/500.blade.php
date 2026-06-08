@extends('layouts.auth')

@section('title', 'Server Error')

@section('content')
    <div class="auth-card p-5 text-center">
        <div class="display-4 fw-bold text-primary">500</div>
        <h1 class="h3 fw-bold">Something went wrong</h1>
        <p class="text-secondary">A server error layout is ready for production error handling.</p>
        <a class="btn btn-primary" href="{{ route('dashboard') }}">Back to Dashboard</a>
    </div>
@endsection
