@extends('layouts.app')
@section('title', 'Edit Ruangan')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Edit Ruangan</h1><p class="mb-0 text-secondary">{{ $room->name }}</p></div></div>
    <x-section-card title="Form Ruangan"><form method="POST" action="{{ route('academic.rooms.update', $room) }}">@method('PUT') @include('academic.rooms._form', ['room' => $room])</form></x-section-card>
@endsection
