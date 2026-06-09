@extends('layouts.app')

@section('title', 'Pembelajaran Saya')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 9</span>
            <h1 class="fw-bold mb-2">Pembelajaran Saya</h1>
            <p class="mb-0 text-secondary">Materi, tugas, dan ujian dari kelas yang diikuti.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-12">
            <x-section-card title="Materi">
                @forelse ($materials as $material)
                    <div class="mini-card mb-2">
                        <div class="fw-bold">{{ $material->title }}</div>
                        <small class="text-secondary">{{ $material->studyClass?->name }} · {{ $material->subject?->name ?? '-' }}</small>

                        @if ($material->description)
                            <p class="text-secondary small mt-2 mb-0">{{ $material->description }}</p>
                        @endif

                        @if ($material->fileUrl() || $material->external_url)
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                @if ($material->fileUrl())
                                    <a class="btn btn-sm btn-light" href="{{ $material->fileUrl() }}" target="_blank">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i> File
                                    </a>
                                @endif

                                @if ($material->external_url)
                                    <a class="btn btn-sm btn-light" href="{{ $material->external_url }}" target="_blank">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Link
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <x-empty-state icon="bi-journal-text" title="Belum ada materi" />
                @endforelse
            </x-section-card>
        </div>

        <div class="col-12 col-xl-6">
            <x-section-card title="Tugas">
                @forelse ($assignments as $assignment)
                    @php($submission = $assignment->submissions->first())
                    <div class="mini-card mb-2">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div>
                                <div class="fw-bold">{{ $assignment->title }}</div>
                                <small class="text-secondary">{{ $assignment->due_at?->format('d M Y H:i') ?? 'Tanpa deadline' }}</small>
                            </div>
                            <span class="badge {{ $submission ? 'text-bg-success' : 'text-bg-warning' }}">{{ $submission ? 'Terkumpul' : 'Belum' }}</span>
                        </div>

                        @if ($assignment->description)
                            <p class="text-secondary small mt-2 mb-0">{{ $assignment->description }}</p>
                        @endif

                        @if (auth()->user()->student)
                            <form class="mt-3" method="POST" action="{{ route('learning.portal.assignments.submit', $assignment) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-12">
                                        <textarea class="form-control" name="answer_text" rows="2" placeholder="Jawaban/catatan">{{ $submission?->answer_text }}</textarea>
                                    </div>
                                    <div class="col-12 col-md">
                                        <input class="form-control" type="file" name="file">
                                    </div>
                                    <div class="col-12 col-md-auto">
                                        <button class="btn btn-primary w-100">
                                            <i class="bi bi-send me-1"></i> Kumpulkan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif

                        @if ($submission?->score !== null)
                            <div class="small text-secondary mt-2">Nilai: {{ $submission->score }} · {{ $submission->feedback }}</div>
                        @endif
                    </div>
                @empty
                    <x-empty-state icon="bi-clipboard" title="Belum ada tugas" />
                @endforelse
            </x-section-card>
        </div>

        <div class="col-12 col-xl-6">
            <x-section-card title="Ujian">
                @forelse ($exams as $exam)
                    @php($result = $exam->results->first())
                    <div class="mini-card mb-2">
                        <div class="fw-bold">{{ $exam->title }}</div>
                        <small class="text-secondary">{{ $exam->exam_at?->format('d M Y H:i') ?? '-' }} · {{ $exam->studyClass?->name }}</small>
                        <div class="mt-2">
                            <span class="badge text-bg-light border">Nilai {{ $result?->score ?? '-' }}/{{ $exam->max_score }}</span>
                        </div>

                        @if ($result?->feedback)
                            <div class="small text-secondary mt-2">{{ $result->feedback }}</div>
                        @endif
                    </div>
                @empty
                    <x-empty-state icon="bi-award" title="Belum ada ujian" />
                @endforelse
            </x-section-card>
        </div>
    </div>
@endsection
