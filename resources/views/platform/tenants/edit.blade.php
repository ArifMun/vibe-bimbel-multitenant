@extends('layouts.app')

@section('title', 'Edit Tenant')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-dark mb-3">Super Admin</span>
            <h1 class="fw-bold mb-2">Edit Tenant</h1>
            <p class="mb-0 text-secondary">{{ $tenant->name }}</p>
        </div>
    </div>

    <x-section-card title="Form Tenant">
        <form method="POST" action="{{ route('platform.tenants.update', $tenant) }}">
            @method('PUT')
            @include('platform.tenants._form', ['tenant' => $tenant])
        </form>
    </x-section-card>
@endsection
