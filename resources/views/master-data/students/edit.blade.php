@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Edit Siswa</h1><p class="mb-0 text-secondary">{{ $student->name }}</p></div></div>
    <x-section-card title="Form Siswa"><form method="POST" action="{{ route('master-data.students.update', $student) }}">@method('PUT') @include('master-data.students._form', ['student' => $student])</form></x-section-card>
@endsection
