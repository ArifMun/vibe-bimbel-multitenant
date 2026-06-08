@extends('layouts.app')

@section('title', 'Tambah Tutor')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Tambah Tutor</h1><p class="mb-0 text-secondary">Daftarkan pengajar untuk tenant aktif.</p></div></div>
    <x-section-card title="Form Tutor"><form method="POST" action="{{ route('master-data.tutors.store') }}">@include('master-data.tutors._form')</form></x-section-card>
@endsection
