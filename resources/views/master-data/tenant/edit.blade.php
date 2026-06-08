@extends('layouts.app')

@section('title', 'Profil Tenant')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 4</span>
            <h1 class="fw-bold mb-2">Profil Tenant</h1>
            <p class="mb-0 text-secondary">Kelola identitas utama tenant bimbel yang sedang aktif.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <x-section-card title="Data Tenant" description="{{ $tenant->slug }}">
        <form method="POST" action="{{ route('master-data.tenant.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <x-form.input name="name" label="Nama Tenant" :value="$tenant->name" required />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input name="email" label="Email" type="email" :value="$tenant->email" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input name="phone" label="Telepon" :value="$tenant->phone" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input name="attendance_radius_meters" label="Radius Default Presensi (meter)" type="number" min="10" max="1000" :value="$tenant->attendance_radius_meters" required />
                </div>
                <div class="col-12">
                    <x-form.textarea name="address" label="Alamat" :value="$tenant->address" rows="3" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input name="latitude" label="Latitude" type="number" step="0.0000001" :value="$tenant->latitude" />
                </div>
                <div class="col-12 col-md-6">
                    <x-form.input name="longitude" label="Longitude" type="number" step="0.0000001" :value="$tenant->longitude" />
                </div>
                <div class="col-12">
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $tenant->is_active))>
                        <label class="form-check-label" for="is_active">Tenant aktif</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </x-section-card>
@endsection
