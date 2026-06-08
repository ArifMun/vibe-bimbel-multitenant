@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
    <x-page-header title="Permissions" description="Matrix layout for mapping roles to application abilities." />

    <x-section-card title="Permission Matrix">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Permission</th><th>Admin</th><th>Manager</th><th>Editor</th><th>Viewer</th></tr></thead>
                <tbody>
                    @foreach (['View dashboard', 'Manage users', 'Edit settings', 'Export reports', 'Approve billing'] as $permission)
                        <tr>
                            <td class="fw-semibold">{{ $permission }}</td>
                            @foreach (['Admin', 'Manager', 'Editor', 'Viewer'] as $role)
                                <td><input class="form-check-input" type="checkbox" @checked($role === 'Admin' || ($loop->parent->iteration <= 3 && $role === 'Manager') || ($loop->parent->iteration === 1 && $role !== 'Admin'))></td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-section-card>
@endsection
