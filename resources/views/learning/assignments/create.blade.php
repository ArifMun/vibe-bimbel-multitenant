@extends('layouts.app')
@section('title', 'Tambah Tugas')
@section('content')<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Tambah Tugas</h1></div></div><x-section-card title="Form Tugas"><form method="POST" action="{{ route('learning.assignments.store') }}" enctype="multipart/form-data">@include('learning.assignments._form')</form></x-section-card>@endsection
