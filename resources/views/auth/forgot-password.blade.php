@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="auth-card p-4 p-lg-5">
        <div class="mb-4">
            <span class="avatar mb-3">LA</span>
            <h1 class="h3 fw-bold mb-1">Reset password</h1>
            <p class="text-secondary mb-0">Enter your email and we will send a reset link.</p>
        </div>

        <form method="POST" action="#">
            @csrf
            <x-form.input name="email" label="Email address" type="email" placeholder="admin@example.com" />
            <button class="btn btn-primary w-100" type="submit">Send reset link</button>
        </form>

        <p class="text-center text-secondary mt-4 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
    </div>
@endsection
