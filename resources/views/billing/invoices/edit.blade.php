@extends('layouts.app')
@section('title', 'Edit Tagihan')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 8</span><h1 class="fw-bold mb-2">Edit Tagihan</h1><p class="mb-0 text-secondary">{{ $invoice->number }} · {{ $invoice->student?->name }}</p></div></div>
    <x-section-card title="Form Tagihan"><form method="POST" action="{{ route('billing.invoices.update', $invoice) }}">@method('PUT') @include('billing.invoices._form', ['invoice' => $invoice])</form></x-section-card>
@endsection
