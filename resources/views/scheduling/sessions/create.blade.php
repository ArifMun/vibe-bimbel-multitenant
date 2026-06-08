@extends('layouts.app')
@section('title', 'Tambah Sesi')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 6</span><h1 class="fw-bold mb-2">Tambah Sesi</h1><p class="mb-0 text-secondary">Buat pertemuan aktual untuk kelas belajar.</p></div></div>
    <x-section-card title="Form Sesi"><form method="POST" action="{{ route('scheduling.sessions.store') }}">@include('scheduling.sessions._form')</form></x-section-card>
@endsection
