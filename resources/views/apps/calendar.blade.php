@extends('layouts.app')

@section('title', 'Calendar')

@section('content')
    <x-page-header title="Calendar" description="Lightweight calendar layout for schedules and milestones.">
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Event</button>
    </x-page-header>

    <x-section-card title="May 2026">
        <div class="calendar-weekdays mb-3">
            @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                <div class="fw-semibold text-secondary small">{{ $day }}</div>
            @endforeach
        </div>
        <div class="calendar-grid">
            @for ($day = 1; $day <= 35; $day++)
                <div class="calendar-cell">
                    <div class="fw-semibold mb-2">{{ $day <= 31 ? $day : '' }}</div>
                    @if (in_array($day, [6, 14, 22]))
                        <span class="badge text-bg-info">Meeting</span>
                    @endif
                    @if (in_array($day, [10, 28]))
                        <span class="badge text-bg-warning">Release</span>
                    @endif
                </div>
            @endfor
        </div>
    </x-section-card>
@endsection
