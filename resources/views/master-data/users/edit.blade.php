@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Edit User</h1><p class="mb-0 text-secondary">{{ $managedUser->email }}</p></div></div>
    <x-section-card title="Form User">
        <form method="POST" action="{{ route('master-data.users.update', $managedUser) }}">
            @method('PUT')
            @include('master-data.users._form', ['managedUser' => $managedUser])
        </form>
    </x-section-card>
@endsection
