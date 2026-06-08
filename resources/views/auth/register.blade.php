@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="auth-card p-4 p-lg-5">
        <div class="mb-4">
            <span class="avatar mb-3">BM</span>
            <h1 class="h3 fw-bold mb-1">Buat akun awal</h1>
            <p class="text-secondary mb-0">Daftarkan user pertama untuk masuk ke dashboard.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <x-form.input name="tenant_name" label="Nama Bimbel" placeholder="Contoh: Bimbel Cerdas" value="{{ old('tenant_name') }}" required autofocus />
            <x-form.input name="name" label="Nama" placeholder="Nama lengkap" value="{{ old('name') }}" required />
            <x-form.input name="email" label="Email address" type="email" placeholder="admin@example.com" value="{{ old('email') }}" required />
            <x-form.input name="password" label="Password" type="password" placeholder="Minimal 8 karakter" required />
            <x-form.input name="password_confirmation" label="Konfirmasi Password" type="password" placeholder="Ulangi password" required />
            <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>

        <p class="text-center text-secondary mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
@endsection
