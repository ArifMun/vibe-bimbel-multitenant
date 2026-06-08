@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="app-card p-4">
        <h1 class="h4 fw-bold mb-4">Edit User</h1>
        <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> Form ini memakai komponen yang sama dengan halaman create.</div>
        <form method="POST" action="#">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6"><x-form.input name="name" label="Name" value="Nadia Putri" /></div>
                <div class="col-md-6"><x-form.input name="email" label="Email" type="email" value="nadia@example.com" /></div>
                <div class="col-md-6"><x-form.select name="role" label="Role" value="admin" :options="['admin' => 'Admin', 'manager' => 'Manager', 'editor' => 'Editor']" /></div>
                <div class="col-md-6"><x-form.input name="joined_at" label="Joined Date" type="date" value="2026-05-26" /></div>
            </div>
            <button class="btn btn-primary" type="submit">Update User</button>
            <a class="btn btn-light" href="{{ route('users.index') }}">Cancel</a>
        </form>
    </div>
@endsection
