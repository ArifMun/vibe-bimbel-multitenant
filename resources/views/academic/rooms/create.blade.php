@extends('layouts.app')
@section('title', 'Tambah Ruangan')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Tambah Ruangan</h1><p class="mb-0 text-secondary">Daftarkan ruangan belajar di cabang.</p></div></div>
    <x-section-card title="Form Ruangan"><form method="POST" action="{{ route('academic.rooms.store') }}">@include('academic.rooms._form')</form></x-section-card>
@endsection
