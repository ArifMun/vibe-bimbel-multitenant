@extends('layouts.app')
@section('title', 'Edit Mapel')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Edit Mapel</h1><p class="mb-0 text-secondary">{{ $subject->name }}</p></div></div>
    <x-section-card title="Form Mapel"><form method="POST" action="{{ route('academic.subjects.update', $subject) }}">@method('PUT') @include('academic.subjects._form', ['subject' => $subject])</form></x-section-card>
@endsection
