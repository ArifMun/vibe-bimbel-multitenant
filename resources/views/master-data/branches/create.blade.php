@extends('layouts.app')

@section('title', 'Tambah Cabang')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Master Data</span>
            <h1 class="fw-bold mb-2">Tambah Cabang</h1>
            <p class="mb-0 text-secondary">Daftarkan lokasi operasional bimbel pada tenant aktif.</p>
        </div>
    </div>

    <x-section-card title="Form Cabang" description="Latitude dan longitude akan dipakai pada modul presensi geolocation.">
        <form method="POST" action="{{ route('master-data.branches.store') }}">
            @include('master-data.branches._form')
        </form>
    </x-section-card>
@endsection
