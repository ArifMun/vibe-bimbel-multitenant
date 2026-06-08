@extends('layouts.app')

@section('title', 'Siswa')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Siswa</h1><p class="mb-0 text-secondary">Kelola peserta bimbel dan relasi orang tua.</p></div><div class="dashboard-hero-actions"><a class="btn btn-primary" href="{{ route('master-data.students.create') }}"><i class="bi bi-plus-lg me-1"></i> Tambah Siswa</a></div></div>
    @if (session('success'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>@endif
    <x-section-card title="Daftar Siswa">
        <form method="GET" action="{{ route('master-data.students.index') }}" class="data-toolbar mb-4"><div class="input-group" style="max-width: 360px;"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari siswa"></div><div class="d-flex flex-wrap gap-2"><button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button></div></form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Kode</th><th>Siswa</th><th>Sekolah</th><th>Orang Tua</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            @forelse ($students as $student)
                <tr><td><span class="badge text-bg-light border">{{ $student->code }}</span></td><td><div class="fw-semibold">{{ $student->name }}</div><small class="text-secondary">{{ $student->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}{{ $student->phone ? ' · '.$student->phone : '' }}</small></td><td><div>{{ $student->school_origin ?: '-' }}</div><small class="text-secondary">{{ $student->grade_level ?: '-' }}</small></td><td><div class="d-flex flex-wrap gap-1">@forelse ($student->parents as $parent)<span class="badge text-bg-light border">{{ $parent->name }}</span>@empty<span class="text-secondary small">Belum ada</span>@endforelse</div></td><td><span class="badge {{ $student->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><div class="table-actions"><a class="btn btn-icon btn-light" href="{{ route('master-data.students.edit', $student) }}"><i class="bi bi-pencil-square"></i></a><form method="POST" action="{{ route('master-data.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">@csrf @method('DELETE')<button class="btn btn-icon btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></div></td></tr>
            @empty
                <tr><td colspan="6"><x-empty-state icon="bi-mortarboard" title="Belum ada siswa" /></td></tr>
            @endforelse
        </tbody></table></div><div class="mt-4">{{ $students->links() }}</div>
    </x-section-card>
@endsection
