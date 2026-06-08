@extends('layouts.app')

@section('title', 'Role & Permission')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 3</span>
            <h1 class="fw-bold mb-2">Role & Permission</h1>
            <p class="mb-0 text-secondary">Kelola fondasi akses untuk admin, tutor, siswa, dan orang tua pada tenant aktif.</p>
        </div>
        <div class="dashboard-hero-actions">
            <span class="btn btn-light disabled"><i class="bi bi-shield-check me-1"></i> Access Ready</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <x-section-card title="Daftar Role" description="Role sistem dibuat per tenant agar akses tiap bimbel tetap terpisah.">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Scope</th>
                                <th>Permission</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $role->name }}</div>
                                        <small class="text-secondary">{{ $role->slug }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $role->tenant_id ? 'text-bg-info' : 'text-bg-dark' }}">
                                            {{ $role->tenant_id ? 'Tenant' : 'Global' }}
                                        </span>
                                    </td>
                                    <td>{{ $role->permissions_count }}</td>
                                    <td>{{ $role->users_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-5">
            <x-section-card title="User Tenant" description="Ringkasan user terbaru dan role yang sudah terpasang.">
                <div class="vstack gap-3">
                    @forelse ($users as $user)
                        <div class="mini-card">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <small class="text-secondary">{{ $user->email }}</small>
                                </div>
                                <span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="mt-3 d-flex flex-wrap gap-2">
                                @forelse ($user->roles as $role)
                                    <span class="badge text-bg-light border">{{ $role->name }}</span>
                                @empty
                                    <span class="text-secondary small">Belum punya role.</span>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <x-empty-state icon="bi-people" title="Belum ada user" description="User tenant akan tampil di sini setelah dibuat." />
                    @endforelse
                </div>
            </x-section-card>
        </div>
    </div>
@endsection
