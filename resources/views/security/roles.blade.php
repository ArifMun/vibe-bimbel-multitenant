@extends('layouts.app')

@section('title', 'Roles')

@section('content')
    <x-page-header title="Roles" description="Role management starter for authorization modules.">
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New Role</button>
    </x-page-header>

    <div class="row g-4">
        @foreach ([['Admin','Full system control', 18], ['Manager','Team and report access', 12], ['Editor','Content management', 8], ['Viewer','Read-only workspace', 4]] as $role)
            <div class="col-md-6 col-xl-3">
                <x-section-card :title="$role[0]" :description="$role[1]">
                    <div class="d-flex justify-content-between align-items-center"><span class="text-secondary">Permissions</span><span class="badge text-bg-primary">{{ $role[2] }}</span></div>
                </x-section-card>
            </div>
        @endforeach
    </div>
@endsection
