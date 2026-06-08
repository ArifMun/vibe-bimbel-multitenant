@extends('layouts.app')
@section('title', 'Edit Sesi')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 6</span><h1 class="fw-bold mb-2">Edit Sesi</h1><p class="mb-0 text-secondary">{{ $session->session_date?->format('d M Y') }} - {{ $session->studyClass?->name }}</p></div></div>
    <x-section-card title="Form Sesi"><form method="POST" action="{{ route('scheduling.sessions.update', $session) }}">@method('PUT') @include('scheduling.sessions._form', ['session' => $session])</form></x-section-card>
@endsection
