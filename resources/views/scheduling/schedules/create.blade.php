@extends('layouts.app')
@section('title', 'Tambah Jadwal')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 6</span><h1 class="fw-bold mb-2">Tambah Jadwal</h1><p class="mb-0 text-secondary">Buat pola jadwal mingguan untuk kelas belajar.</p></div></div>
    <x-section-card title="Form Jadwal"><form method="POST" action="{{ route('scheduling.schedules.store') }}">@include('scheduling.schedules._form')</form></x-section-card>
@endsection
