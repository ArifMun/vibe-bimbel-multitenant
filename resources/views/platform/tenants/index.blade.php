@extends('layouts.app')

@section('title', 'Kelola Tenant')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-dark mb-3">Super Admin</span>
            <h1 class="fw-bold mb-2">Kelola Tenant</h1>
            <p class="mb-0 text-secondary">Tambah, edit, aktif/nonaktif, dan pantau seluruh bimbel yang memakai platform ini.</p>
        </div>
        <div class="dashboard-hero-actions">
            <a class="btn btn-primary" href="{{ route('platform.tenants.create') }}">
                <i class="bi bi-plus-lg me-1"></i> Tambah Tenant
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <x-section-card title="Daftar Tenant" description="Halaman ini hanya tersedia untuk role super-admin.">
        <form method="GET" action="{{ route('platform.tenants.index') }}" class="data-toolbar mb-4">
            <div class="input-group" style="max-width: 360px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari tenant">
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                @if ($search !== '')
                    <a class="btn btn-outline-secondary" href="{{ route('platform.tenants.index') }}"><i class="bi bi-x-lg me-1"></i> Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tenant</th>
                        <th>Kontak</th>
                        <th>Cabang</th>
                        <th>User</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tenants as $tenant)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $tenant->name }}</div>
                                <small class="text-secondary">{{ $tenant->slug }}</small>
                            </td>
                            <td>
                                <div>{{ $tenant->phone ?: '-' }}</div>
                                <small class="text-secondary">{{ $tenant->email ?: '-' }}</small>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $tenant->branches_count }} cabang</span></td>
                            <td><span class="badge text-bg-light border">{{ $tenant->users_count }} user</span></td>
                            <td>
                                <span class="badge {{ $tenant->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $tenant->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <a class="btn btn-icon btn-light" href="{{ route('platform.tenants.edit', $tenant) }}" data-bs-toggle="tooltip" data-bs-title="Edit tenant">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('platform.tenants.destroy', $tenant) }}" onsubmit="return confirm('Hapus tenant ini? Tenant yang masih punya user tidak bisa dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-icon btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-title="Hapus tenant">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state icon="bi-buildings" title="Belum ada tenant" description="Tenant baru akan tampil setelah registrasi bimbel." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $tenants->links() }}</div>
    </x-section-card>
@endsection
