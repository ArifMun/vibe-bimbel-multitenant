@extends('layouts.app')
@section('title', 'Edit Ujian')
@section('content')<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Edit Ujian</h1></div></div><x-section-card title="Form Ujian"><form method="POST" action="{{ route('learning.exams.update', $exam) }}">@method('PUT') @include('learning.exams._form')</form></x-section-card>@endsection
