@extends('layouts.app')

@section('title', 'User')

@section('content')
    <div class="dashboard-hero mb-4">
        <div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">User</h1><p class="mb-0 text-secondary">Kelola akun login dalam tenant aktif.</p></div>
        <div class="dashboard-hero-actions"><a class="btn btn-primary" href="{{ route('master-data.users.create') }}"><i class="bi bi-plus-lg me-1"></i> Tambah User</a></div>
    </div>
    @if (session('success'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>@endif
    <x-section-card title="Daftar User">
        <form method="GET" action="{{ route('master-data.users.index') }}" class="data-toolbar mb-4">
            <div class="input-group" style="max-width: 360px;"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" name="search" type="search" value="{{ $search }}" placeholder="Cari user"></div>
            <div class="d-flex flex-wrap gap-2"><button class="btn btn-light" type="submit"><i class="bi bi-search me-1"></i> Cari</button></div>
        </form>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><div class="d-flex flex-wrap gap-1">@forelse ($user->roles as $role)<span class="badge text-bg-light border">{{ $role->name }}</span>@empty<span class="text-secondary small">Belum ada</span>@endforelse</div></td>
                            <td><span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end">
                                <div class="table-actions">
                                    <a class="btn btn-icon btn-light" href="{{ route('master-data.users.edit', $user) }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('master-data.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-icon btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state icon="bi-people" title="Belum ada user" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </x-section-card>
@endsection
