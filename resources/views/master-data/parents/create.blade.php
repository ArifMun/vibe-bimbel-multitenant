@extends('layouts.app')

@section('title', 'Tambah Orang Tua')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Tambah Orang Tua</h1><p class="mb-0 text-secondary">Daftarkan data wali/orang tua siswa.</p></div></div>
    <x-section-card title="Form Orang Tua"><form method="POST" action="{{ route('master-data.parents.store') }}">@include('master-data.parents._form')</form></x-section-card>
@endsection
