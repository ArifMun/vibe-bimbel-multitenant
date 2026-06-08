@extends('layouts.app')

@section('title', 'Edit Tutor')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Edit Tutor</h1><p class="mb-0 text-secondary">{{ $tutor->name }}</p></div></div>
    <x-section-card title="Form Tutor"><form method="POST" action="{{ route('master-data.tutors.update', $tutor) }}">@method('PUT') @include('master-data.tutors._form', ['tutor' => $tutor])</form></x-section-card>
@endsection
