@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 4</span><h1 class="fw-bold mb-2">Tambah User</h1><p class="mb-0 text-secondary">Buat akun user untuk tenant aktif.</p></div></div>
    <x-section-card title="Form User">
        <form method="POST" action="{{ route('master-data.users.store') }}">
            @include('master-data.users._form')
        </form>
    </x-section-card>
@endsection
