@extends('layouts.auth')

@section('title', 'Lock Screen')

@section('content')
    <div class="auth-card p-4 p-lg-5 text-center">
        <span class="avatar mx-auto mb-3" style="height: 5rem; width: 5rem;">AD</span>
        <h1 class="h3 fw-bold mb-1">Session locked</h1>
        <p class="text-secondary">Enter password to continue.</p>
        <form method="POST" action="#">
            @csrf
            <x-form.input name="password" label="Password" type="password" placeholder="Enter password" />
            <button class="btn btn-primary w-100">Unlock</button>
        </form>
        <a class="d-inline-block mt-4" href="{{ route('login') }}">Use another account</a>
    </div>
@endsection
