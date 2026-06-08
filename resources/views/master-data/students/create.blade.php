@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Tambah Siswa</h1><p class="mb-0 text-secondary">Daftarkan peserta bimbel untuk tenant aktif.</p></div></div>
    <x-section-card title="Form Siswa"><form method="POST" action="{{ route('master-data.students.store') }}">@include('master-data.students._form')</form></x-section-card>
@endsection
