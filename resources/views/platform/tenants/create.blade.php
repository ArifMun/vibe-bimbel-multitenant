@extends('layouts.app')

@section('title', 'Tambah Tenant')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-dark mb-3">Super Admin</span>
            <h1 class="fw-bold mb-2">Tambah Tenant</h1>
            <p class="mb-0 text-secondary">Buat bimbel baru dan admin awalnya dari area platform.</p>
        </div>
    </div>

    <x-section-card title="Form Tenant">
        <form method="POST" action="{{ route('platform.tenants.store') }}">
            @include('platform.tenants._form')
        </form>
    </x-section-card>
@endsection
