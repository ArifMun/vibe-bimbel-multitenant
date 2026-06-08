@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 7</span>
            <h1 class="fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="mb-0 text-secondary">{{ auth()->user()->tenant?->name ?? 'Super Admin' }} sudah aktif sebagai konteks tenant.</p>
        </div>
        <div class="dashboard-hero-actions">
            <a class="btn btn-primary" href="{{ route('profile.index') }}"><i class="bi bi-person me-1"></i> Profile</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ([
            ['label' => 'Presensi', 'value' => \App\Models\AttendanceRecord::query()->forCurrentTenant()->count(), 'icon' => 'bi-clipboard-check', 'trend' => 'M7'],
            ['label' => 'Sesi', 'value' => \App\Models\LearningSession::query()->forCurrentTenant()->count(), 'icon' => 'bi-calendar-check', 'trend' => 'M6'],
            ['label' => 'Kelas', 'value' => \App\Models\StudyClass::query()->forCurrentTenant()->count(), 'icon' => 'bi-easel', 'trend' => 'Akademik'],
            ['label' => 'Tenant', 'value' => auth()->user()->tenant?->name ?? 'Global', 'icon' => 'bi-building', 'trend' => 'M2'],
        ] as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" />
            </div>
        @endforeach
    </div>

    <x-section-card title="Presensi geolocation" description="Siswa dapat presensi mandiri dengan validasi radius cabang, dan admin dapat mencatat presensi manual.">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="mini-card h-100">
                    <div class="fw-bold mb-1">Radius Cabang</div>
                    <p class="text-secondary mb-0">Presensi dihitung dari koordinat cabang dan radius yang sudah diatur.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mini-card h-100">
                    <div class="fw-bold mb-1">Presensi Mandiri</div>
                    <p class="text-secondary mb-0">Siswa bisa mengirim lokasi dari browser untuk check-in sesi hari ini.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mini-card h-100">
                    <div class="fw-bold mb-1">Kontrol Admin</div>
                    <p class="text-secondary mb-0">Admin atau tutor dapat mencatat dan mengoreksi status kehadiran siswa.</p>
                </div>
            </div>
        </div>
    </x-section-card>
@endsection
