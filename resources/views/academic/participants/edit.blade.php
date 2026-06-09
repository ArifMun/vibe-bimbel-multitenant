@extends('layouts.app')

@section('title', 'Kelola Peserta Kelas')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 7</span>
            <h1 class="fw-bold mb-2">Kelola Peserta Kelas</h1>
            <p class="mb-0 text-secondary">{{ $class->name }} · {{ $class->program?->name ?? 'Program belum ditentukan' }}</p>
        </div>
    </div>

    <x-section-card title="Pilih Siswa">
        <form method="POST" action="{{ route('academic.participants.update', $class) }}">
            @csrf
            @method('PUT')
            @php($selectedStudents = collect(old('student_ids', $class->students->pluck('id')->all()))->map(fn ($id) => (string) $id)->all())
            @include('academic.participants._student-picker', ['students' => $students, 'selectedStudents' => $selectedStudents])

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan Peserta</button>
                <a class="btn btn-light" href="{{ route('academic.participants.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
        </form>
    </x-section-card>
@endsection
