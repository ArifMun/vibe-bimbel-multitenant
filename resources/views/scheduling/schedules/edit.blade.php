@extends('layouts.app')
@section('title', 'Edit Jadwal')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 6</span><h1 class="fw-bold mb-2">Edit Jadwal</h1><p class="mb-0 text-secondary">{{ $schedule->dayName() }} {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</p></div></div>
    <x-section-card title="Form Jadwal"><form method="POST" action="{{ route('scheduling.schedules.update', $schedule) }}">@method('PUT') @include('scheduling.schedules._form', ['schedule' => $schedule])</form></x-section-card>
@endsection
