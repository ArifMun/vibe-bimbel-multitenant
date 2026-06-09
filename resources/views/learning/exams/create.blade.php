@extends('layouts.app')
@section('title', 'Tambah Ujian')
@section('content')<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Tambah Ujian</h1></div></div><x-section-card title="Form Ujian"><form method="POST" action="{{ route('learning.exams.store') }}">@include('learning.exams._form')</form></x-section-card>@endsection
