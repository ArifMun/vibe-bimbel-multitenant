@extends('layouts.app')
@section('title', 'Tambah Kelas')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Tambah Kelas</h1><p class="mb-0 text-secondary">Buat rombongan belajar untuk program tertentu.</p></div></div>
    <x-section-card title="Form Kelas"><form method="POST" action="{{ route('academic.classes.store') }}">@include('academic.classes._form')</form></x-section-card>
@endsection
