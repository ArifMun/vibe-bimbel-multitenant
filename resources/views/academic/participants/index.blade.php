@extends('layouts.app')

@section('title', 'Peserta Kelas')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 7</span>
            <h1 class="fw-bold mb-2">Peserta Kelas</h1>
            <p class="mb-0 text-secondary">Kelola siswa yang terdaftar pada setiap kelas.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
    @endif

    <x-section-card title="Daftar Kelas">
        <form method="GET" action="{{ route('academic.participants.index') }}" class="data-toolbar mb-4">
            <div class="input-group" style="max-width:360px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari kelas">
            </div>
            <button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th>Program</th>
                        <th>Jumlah Peserta</th>
                        <th>Peserta</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $class)
                        <tr>
                            <td><div class="fw-semibold">{{ $class->name }}</div><small class="text-secondary">{{ $class->code }}</small></td>
                            <td>{{ $class->program?->name ?? '-' }}</td>
                            <td><span class="badge text-bg-light border">{{ $class->students_count }} siswa</span></td>
                            <td><small class="text-secondary">{{ $class->students->take(3)->pluck('name')->implode(', ') ?: 'Belum ada peserta' }}{{ $class->students_count > 3 ? ', ...' : '' }}</small></td>
                            <td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('academic.participants.edit', $class) }}"><i class="bi bi-person-check me-1"></i> Kelola</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state icon="bi-person-lines-fill" title="Belum ada kelas" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $classes->links() }}</div>
    </x-section-card>
@endsection
