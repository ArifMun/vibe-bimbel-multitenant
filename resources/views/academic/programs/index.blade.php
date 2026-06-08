@extends('layouts.app')

@section('title', 'Program')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 5</span><h1 class="fw-bold mb-2">Program</h1><p class="mb-0 text-secondary">Kelola program belajar dan biaya dasarnya.</p></div><div class="dashboard-hero-actions"><a class="btn btn-primary" href="{{ route('academic.programs.create') }}"><i class="bi bi-plus-lg me-1"></i> Tambah Program</a></div></div>
    @if (session('success'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>@endif
    <x-section-card title="Daftar Program">
        <form method="GET" action="{{ route('academic.programs.index') }}" class="data-toolbar mb-4"><div class="input-group" style="max-width:360px;"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari program"></div><div class="d-flex flex-wrap gap-2"><button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button></div></form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Kode</th><th>Program</th><th>Durasi</th><th>Biaya</th><th>Mapel/Kelas</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            @forelse ($programs as $program)
                <tr><td><span class="badge text-bg-light border">{{ $program->code }}</span></td><td><div class="fw-semibold">{{ $program->name }}</div><small class="text-secondary">{{ $program->description ?: '-' }}</small></td><td>{{ $program->duration_months }} bulan</td><td>Rp {{ number_format($program->fee, 0, ',', '.') }}</td><td><span class="badge text-bg-light border">{{ $program->subjects_count }} mapel</span> <span class="badge text-bg-light border">{{ $program->classes_count }} kelas</span></td><td><span class="badge {{ $program->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $program->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><div class="table-actions"><a class="btn btn-icon btn-light" href="{{ route('academic.programs.edit', $program) }}"><i class="bi bi-pencil-square"></i></a><form method="POST" action="{{ route('academic.programs.destroy', $program) }}" onsubmit="return confirm('Hapus program ini?')">@csrf @method('DELETE')<button class="btn btn-icon btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></div></td></tr>
            @empty
                <tr><td colspan="7"><x-empty-state icon="bi-journal-bookmark" title="Belum ada program" /></td></tr>
            @endforelse
        </tbody></table></div><div class="mt-4">{{ $programs->links() }}</div>
    </x-section-card>
@endsection
