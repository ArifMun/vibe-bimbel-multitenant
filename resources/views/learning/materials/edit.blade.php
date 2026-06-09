@extends('layouts.app')
@section('title', 'Edit Materi')
@section('content')
<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Edit Materi</h1></div></div>
<x-section-card title="Form Materi"><form method="POST" action="{{ route('learning.materials.update', $material) }}" enctype="multipart/form-data">@method('PUT') @include('learning.materials._form')</form></x-section-card>
@endsection
