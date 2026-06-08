@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    @php($user = auth()->user())

    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Account</span>
            <h1 class="fw-bold mb-2">Profile Saya</h1>
            <p class="mb-0 text-secondary">Perbarui informasi akun dan foto profile yang tampil di aplikasi.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="app-card p-4 text-center h-100">
                <span class="profile-photo mx-auto mb-3">
                    @if ($user->photoUrl())
                        <img src="{{ $user->photoUrl() }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ $user->initials() }}</span>
                    @endif
                </span>
                <h2 class="h4 fw-bold mb-1">{{ $user->name }}</h2>
                <p class="text-secondary mb-3">{{ $user->email }}</p>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    @forelse ($user->roles as $role)
                        <span class="badge text-bg-light border">{{ $role->name }}</span>
                    @empty
                        <span class="badge text-bg-secondary">Tanpa role</span>
                    @endforelse
                </div>
                <div class="mini-card text-start">
                    <div class="small text-secondary mb-1">Tenant</div>
                    <div class="fw-semibold">{{ $user->tenant?->name ?? 'Global access' }}</div>
                </div>
                @if ($user->photo_path)
                    <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-3" onsubmit="return confirm('Hapus foto profile?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger w-100" type="submit">
                            <i class="bi bi-trash me-1"></i> Hapus Foto
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <x-section-card title="Informasi Profile" description="Gunakan foto JPG, PNG, atau WebP maksimal 2 MB.">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <x-form.input name="name" label="Nama" :value="$user->name" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <x-form.input name="email" label="Email" type="email" :value="$user->email" required />
                        </div>
                        <div class="col-12">
                            <x-form.input name="photo" label="Foto Profile" type="file" accept="image/png,image/jpeg,image/webp" />
                        </div>
                        <div class="col-12">
                            <x-form.textarea name="bio" label="Bio" :value="$user->bio" rows="4" placeholder="Catatan singkat tentang profile ini" />
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-save me-1"></i> Simpan Profile
                        </button>
                    </div>
                </form>
            </x-section-card>
        </div>
    </div>
@endsection
