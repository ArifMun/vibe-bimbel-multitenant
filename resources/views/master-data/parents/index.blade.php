@extends('layouts.app')

@section('title', 'Orang Tua')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Orang Tua</h1><p class="mb-0 text-secondary">Kelola data orang tua/wali siswa.</p></div><div class="dashboard-hero-actions"><a class="btn btn-primary" href="{{ route('master-data.parents.create') }}"><i class="bi bi-plus-lg me-1"></i> Tambah Orang Tua</a></div></div>
    @if (session('success'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>@endif
    <x-section-card title="Daftar Orang Tua">
        <form method="GET" action="{{ route('master-data.parents.index') }}" class="data-toolbar mb-4"><div class="input-group" style="max-width: 360px;"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari orang tua"></div><div class="d-flex flex-wrap gap-2"><button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button></div></form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama</th><th>Kontak</th><th>Siswa</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            @forelse ($parents as $parent)
                <tr><td><div class="fw-semibold">{{ $parent->name }}</div><small class="text-secondary">{{ $parent->address ?: 'Alamat belum diisi' }}</small></td><td><div>{{ $parent->phone ?: '-' }}</div><small class="text-secondary">{{ $parent->email ?: '-' }}</small></td><td><span class="badge text-bg-light border">{{ $parent->students_count }} siswa</span></td><td><span class="badge {{ $parent->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $parent->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><div class="table-actions"><a class="btn btn-icon btn-light" href="{{ route('master-data.parents.edit', $parent) }}"><i class="bi bi-pencil-square"></i></a><form method="POST" action="{{ route('master-data.parents.destroy', $parent) }}" onsubmit="return confirm('Hapus orang tua ini?')">@csrf @method('DELETE')<button class="btn btn-icon btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form></div></td></tr>
            @empty
                <tr><td colspan="5"><x-empty-state icon="bi-person-hearts" title="Belum ada orang tua" /></td></tr>
            @endforelse
        </tbody></table></div><div class="mt-4">{{ $parents->links() }}</div>
    </x-section-card>
@endsection
