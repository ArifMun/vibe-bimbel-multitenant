@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="app-card p-4">
        <x-page-header title="Users" description="Manage user data with reusable table styling.">
            <a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-plus-lg me-1"></i> Add User</a>
        </x-page-header>
        <x-data-toolbar search-placeholder="Search users">
            <button class="btn btn-light"><i class="bi bi-funnel me-1"></i> Filter</button>
            <button class="btn btn-light"><i class="bi bi-upload me-1"></i> Import</button>
        </x-data-toolbar>
        @include('users.partials.table')
        <nav class="mt-4" aria-label="User pagination">
            <ul class="pagination mb-0">
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
                <li class="page-item active"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
@endsection
