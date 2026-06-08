@extends('layouts.app')

@section('title', 'Edit Cabang')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Master Data</span>
            <h1 class="fw-bold mb-2">Edit Cabang</h1>
            <p class="mb-0 text-secondary">Perbarui identitas, kontak, dan lokasi cabang.</p>
        </div>
    </div>

    <x-section-card title="Form Cabang" description="{{ $branch->name }}">
        <form method="POST" action="{{ route('master-data.branches.update', $branch) }}">
            @method('PUT')
            @include('master-data.branches._form', ['branch' => $branch])
        </form>
    </x-section-card>
@endsection
