@extends('layouts.app')
@section('title', 'Tambah Mapel')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Tambah Mapel</h1><p class="mb-0 text-secondary">Buat mata pelajaran untuk program belajar.</p></div></div>
    <x-section-card title="Form Mapel"><form method="POST" action="{{ route('academic.subjects.store') }}">@include('academic.subjects._form')</form></x-section-card>
@endsection
