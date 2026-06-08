@extends('layouts.app')

@section('title', 'Cabang')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Master Data</span>
            <h1 class="fw-bold mb-2">Cabang</h1>
            <p class="mb-0 text-secondary">Kelola lokasi cabang untuk tenant {{ auth()->user()->tenant?->name ?? 'aktif' }}.</p>
        </div>
        <div class="dashboard-hero-actions">
            <a class="btn btn-primary" href="{{ route('master-data.branches.create') }}">
                <i class="bi bi-plus-lg me-1"></i> Tambah Cabang
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <x-section-card title="Daftar Cabang" description="Data cabang dipisahkan berdasarkan tenant yang sedang login.">
        <form method="GET" action="{{ route('master-data.branches.index') }}" class="data-toolbar mb-4">
            <div class="input-group" style="max-width: 360px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari cabang">
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-light" type="submit">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                @if ($search !== '')
                    <a class="btn btn-outline-secondary" href="{{ route('master-data.branches.index') }}">
                        <i class="bi bi-x-lg me-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($branches->isEmpty())
            <x-empty-state icon="bi-buildings" title="Belum ada cabang" description="Tambahkan cabang pertama untuk tenant ini.">
                <a class="btn btn-primary" href="{{ route('master-data.branches.create') }}">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Cabang
                </a>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Cabang</th>
                            <th>Kontak</th>
                            <th>Lokasi</th>
                            <th>Radius</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($branches as $branch)
                            <tr>
                                <td>
                                    <span class="badge text-bg-light border">{{ $branch->code }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $branch->name }}</div>
                                    <small class="text-secondary">{{ $branch->address ?: 'Alamat belum diisi' }}</small>
                                </td>
                                <td>
                                    <div>{{ $branch->phone ?: '-' }}</div>
                                    <small class="text-secondary">{{ $branch->email ?: '-' }}</small>
                                </td>
                                <td>
                                    @if ($branch->latitude && $branch->longitude)
                                        <span class="small">{{ $branch->latitude }}, {{ $branch->longitude }}</span>
                                    @else
                                        <span class="text-secondary small">Belum diatur</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge text-bg-info">{{ $branch->attendance_radius_meters }} m</span>
                                </td>
                                <td>
                                    <span class="badge {{ $branch->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="table-actions">
                                        <a class="btn btn-icon btn-light" href="{{ route('master-data.branches.edit', $branch) }}" data-bs-toggle="tooltip" data-bs-title="Edit cabang">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route('master-data.branches.destroy', $branch) }}" onsubmit="return confirm('Hapus cabang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-title="Hapus cabang">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $branches->links() }}
            </div>
        @endif
    </x-section-card>
@endsection
