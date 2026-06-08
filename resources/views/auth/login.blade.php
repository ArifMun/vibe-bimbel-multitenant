@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="auth-card p-4 p-lg-5">
        <div class="mb-4">
            <span class="avatar mb-3">BM</span>
            <h1 class="h3 fw-bold mb-1">Masuk ke sistem</h1>
            <p class="text-secondary mb-0">Login untuk mengelola aplikasi bimbel multi-tenant.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-form.input name="email" label="Email address" type="email" placeholder="admin@example.com" value="{{ old('email') }}" required autofocus />
            <x-form.input name="password" label="Password" type="password" placeholder="Masukkan password" required />
            <div class="d-flex justify-content-between align-items-center mb-4">
                <x-form.checkbox name="remember" label="Remember me" />
                <a href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>

        <p class="text-center text-secondary mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
    </div>
@endsection
