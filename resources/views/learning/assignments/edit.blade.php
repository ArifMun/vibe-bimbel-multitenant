@extends('layouts.app')
@section('title', 'Edit Tugas')
@section('content')<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Edit Tugas</h1></div></div><x-section-card title="Form Tugas"><form method="POST" action="{{ route('learning.assignments.update', $assignment) }}" enctype="multipart/form-data">@method('PUT') @include('learning.assignments._form')</form></x-section-card>@endsection
