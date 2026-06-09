@extends('layouts.app')
@section('title', 'Tambah Materi')
@section('content')
<div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 9</span><h1 class="fw-bold mb-2">Tambah Materi</h1></div></div>
<x-section-card title="Form Materi"><form method="POST" action="{{ route('learning.materials.store') }}" enctype="multipart/form-data">@include('learning.materials._form')</form></x-section-card>
@endsection
