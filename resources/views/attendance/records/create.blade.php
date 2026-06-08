@extends('layouts.app')
@section('title', 'Tambah Presensi')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 7</span><h1 class="fw-bold mb-2">Tambah Presensi</h1><p class="mb-0 text-secondary">Catat kehadiran siswa secara manual atau dengan koordinat.</p></div></div>
    <x-section-card title="Form Presensi"><form method="POST" action="{{ route('attendance.records.store') }}">@include('attendance.records._form')</form></x-section-card>
@endsection
