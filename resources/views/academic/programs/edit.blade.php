@extends('layouts.app')

@section('title', 'Edit Program')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Edit Program</h1><p class="mb-0 text-secondary">{{ $program->name }}</p></div></div>
    <x-section-card title="Form Program"><form method="POST" action="{{ route('academic.programs.update', $program) }}">@method('PUT') @include('academic.programs._form', ['program' => $program])</form></x-section-card>
@endsection
