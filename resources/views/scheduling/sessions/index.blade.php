@extends('layouts.app')

@section('title', 'Sesi')

@section('content')
    @php
        $user = auth()->user();
        $canManageSessions = $user?->hasPermission('schedules.manage') ?? false;
    @endphp

    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 7</span>
            <h1 class="fw-bold mb-2">Sesi</h1>
            <p class="mb-0 text-secondary">Kelola pertemuan aktual berdasarkan tanggal.</p>
        </div>
        @if ($canManageSessions)
            <div class="dashboard-hero-actions">
                <a class="btn btn-primary" href="{{ route('scheduling.sessions.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Sesi
                </a>
            </div>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <x-section-card title="Daftar Sesi">
        <form method="GET" action="{{ route('scheduling.sessions.index') }}" class="data-toolbar mb-4">
            <div class="input-group" style="max-width:360px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari sesi atau kelas">
            </div>
            <button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal/Jam</th>
                        <th>Kelas</th>
                        <th>Materi</th>
                        <th>Tutor/Lokasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sessions as $session)
                        @php
                            $statusClass = [
                                'scheduled' => 'text-bg-primary',
                                'ongoing' => 'text-bg-warning',
                                'completed' => 'text-bg-success',
                                'cancelled' => 'text-bg-secondary',
                            ][$session->status] ?? 'text-bg-light';
                            $canUpdateOwnStatus = $session->tutor?->user_id === $user?->id;
                            $canUpdateStatus = $canManageSessions || $canUpdateOwnStatus;
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $session->session_date?->format('d M Y') }}</div>
                                <small class="text-secondary">{{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $session->studyClass?->name }}</div>
                                <small class="text-secondary">{{ $session->subject?->name ?? 'Mapel belum ditentukan' }}</small>
                            </td>
                            <td>
                                <div>{{ $session->topic ?? '-' }}</div>
                                <small class="text-secondary">{{ $session->notes ? str($session->notes)->limit(50) : 'Tanpa catatan' }}</small>
                            </td>
                            <td>
                                <div>{{ $session->tutor?->name ?? '-' }}</div>
                                <small class="text-secondary">{{ $session->branch?->name ?? '-' }} / {{ $session->room?->name ?? '-' }}</small>
                            </td>
                            <td><span class="badge {{ $statusClass }}">{{ $session->statusLabel() }}</span></td>
                            <td class="text-end">
                                <div class="table-actions">
                                    @if ($canUpdateStatus)
                                        <form method="POST" action="{{ route('scheduling.sessions.status', $session) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select class="form-select form-select-sm" name="status" onchange="this.form.submit()" aria-label="Ubah status sesi">
                                                @foreach (\App\Models\LearningSession::STATUSES as $status => $label)
                                                    <option value="{{ $status }}" @selected($session->status === $status)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif

                                    @if ($canManageSessions)
                                        <a class="btn btn-icon btn-light" href="{{ route('scheduling.sessions.edit', $session) }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route('scheduling.sessions.destroy', $session) }}" onsubmit="return confirm('Hapus sesi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state icon="bi-calendar-check" title="Belum ada sesi" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $sessions->links() }}</div>
    </x-section-card>
@endsection
