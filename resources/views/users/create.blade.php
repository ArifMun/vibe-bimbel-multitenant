@extends('layouts.app')

@section('title', 'Create User')

@section('content')
    <div class="app-card p-4">
        <h1 class="h4 fw-bold mb-4">Create User</h1>
        <form method="POST" action="#" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6"><x-form.input name="name" label="Name" placeholder="Full name" /></div>
                <div class="col-md-6"><x-form.input name="email" label="Email" type="email" placeholder="name@example.com" /></div>
                <div class="col-md-6"><x-form.select name="role" label="Role" :options="['admin' => 'Admin', 'manager' => 'Manager', 'editor' => 'Editor']" /></div>
                <div class="col-md-6"><x-form.input name="joined_at" label="Joined Date" type="date" /></div>
                <div class="col-md-6"><x-form.input name="avatar" label="Avatar" type="file" /></div>
                <div class="col-12"><x-form.textarea name="bio" label="Bio" placeholder="Short profile description" /></div>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Status</label>
                <x-form.radio name="status" label="Active" value="active" checked />
                <x-form.radio name="status" label="Inactive" value="inactive" />
                @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <x-form.checkbox name="send_invite" label="Send invitation email" checked />
            <button class="btn btn-primary" type="submit">Save User</button>
            <a class="btn btn-light" href="{{ route('users.index') }}">Cancel</a>
        </form>
    </div>
@endsection
