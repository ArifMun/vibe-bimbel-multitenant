@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Edit Kelas</h1><p class="mb-0 text-secondary">{{ $class->name }}</p></div></div>
    <x-section-card title="Form Kelas"><form method="POST" action="{{ route('academic.classes.update', $class) }}">@method('PUT') @include('academic.classes._form', ['class' => $class])</form></x-section-card>
@endsection
