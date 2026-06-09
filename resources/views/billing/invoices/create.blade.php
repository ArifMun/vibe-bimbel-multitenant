@extends('layouts.app')
@section('title', 'Tambah Tagihan')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 8</span><h1 class="fw-bold mb-2">Tambah Tagihan</h1><p class="mb-0 text-secondary">Buat tagihan pembayaran untuk siswa.</p></div></div>
    <x-section-card title="Form Tagihan"><form method="POST" action="{{ route('billing.invoices.store') }}">@include('billing.invoices._form')</form></x-section-card>
@endsection
