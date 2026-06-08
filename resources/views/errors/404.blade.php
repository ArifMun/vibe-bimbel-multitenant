@extends('layouts.auth')

@section('title', 'Page Not Found')

@section('content')
    <div class="auth-card p-5 text-center">
        <div class="display-4 fw-bold text-primary">404</div>
        <h1 class="h3 fw-bold">Page not found</h1>
        <p class="text-secondary">The page you are looking for does not exist or has been moved.</p>
        <a class="btn btn-primary" href="{{ route('dashboard') }}">Back to Dashboard</a>
    </div>
@endsection
