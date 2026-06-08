@extends('layouts.app')
@section('title', 'Edit Presensi')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 7</span><h1 class="fw-bold mb-2">Edit Presensi</h1><p class="mb-0 text-secondary">{{ $record->student?->name }} - {{ $record->learningSession?->session_date?->format('d M Y') }}</p></div></div>
    <x-section-card title="Form Presensi"><form method="POST" action="{{ route('attendance.records.update', $record) }}">@method('PUT') @include('attendance.records._form', ['record' => $record])</form></x-section-card>
@endsection
