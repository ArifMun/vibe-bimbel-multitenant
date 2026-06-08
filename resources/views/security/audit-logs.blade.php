@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
    <x-page-header title="Audit Logs" description="Track critical system and user activity." />

    <x-section-card title="Activity Log">
        <x-data-toolbar search-placeholder="Search logs">
            <button class="btn btn-light"><i class="bi bi-calendar3 me-1"></i> Date</button>
            <button class="btn btn-light"><i class="bi bi-download me-1"></i> Export</button>
        </x-data-toolbar>
        <div class="vstack gap-3">
            @foreach ([['success','Admin User updated settings','May 26, 2026 22:10'], ['warning','Manager exported customer list','May 26, 2026 21:42'], ['danger','Failed login attempt blocked','May 26, 2026 21:20'], ['success','Invoice INV-2048 created','May 26, 2026 20:55']] as $log)
                <div class="mini-card d-flex gap-3"><span class="status-dot {{ $log[0] }} mt-2"></span><div><div class="fw-semibold">{{ $log[1] }}</div><small class="text-secondary">{{ $log[2] }}</small></div></div>
            @endforeach
        </div>
    </x-section-card>
@endsection
