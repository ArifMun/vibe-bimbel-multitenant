@extends('layouts.app')

@section('title', 'Nilai Ujian')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 9</span>
            <h1 class="fw-bold mb-2">Nilai Ujian</h1>
            <p class="mb-0 text-secondary">{{ $exam->title }}</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <x-section-card title="Input Nilai">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th style="width: 160px;">Nilai</th>
                        <th>Feedback</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exam->studyClass->students as $student)
                        @php($result = $exam->results->firstWhere('student_id', $student->id))
                        <tr>
                            <td>{{ $student->name }}</td>
                            <td>
                                <form id="exam-result-{{ $student->id }}" method="POST" action="{{ route('learning.exams.results.store', $exam) }}">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input class="form-control form-control-sm" name="score" value="{{ old('score', $result?->score) }}" placeholder="0-{{ $exam->max_score }}">
                                </form>
                            </td>
                            <td>
                                <input class="form-control form-control-sm" form="exam-result-{{ $student->id }}" name="feedback" value="{{ old('feedback', $result?->feedback) }}" placeholder="Feedback singkat">
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-primary" form="exam-result-{{ $student->id }}">
                                    Simpan
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">Belum ada siswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-section-card>
@endsection
