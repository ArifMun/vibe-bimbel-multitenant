<div class="col-12">
    <div class="app-card-muted p-3">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
            <div>
                <div class="fw-bold">Akun Login {{ $roleLabel }}</div>
                <small class="text-secondary">Opsional. Jika diisi, user login baru akan dibuat dan otomatis tertaut ke profil ini.</small>
            </div>
            @if ($linkedUser)
                <span class="badge text-bg-success">Sudah tertaut</span>
            @else
                <span class="badge text-bg-light border">Role otomatis: {{ $roleLabel }}</span>
            @endif
        </div>

        @if ($linkedUser)
            <div class="mini-card">
                <div class="fw-semibold">{{ $linkedUser->name }}</div>
                <small class="text-secondary">{{ $linkedUser->email }}</small>
            </div>
        @else
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <x-form.input name="login_email" label="Email Login" type="email" placeholder="email@login.test" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form.input name="login_password" label="Password Login" type="password" placeholder="Minimal 8 karakter" />
                </div>
                <div class="col-12 col-md-4">
                    <x-form.input name="login_password_confirmation" label="Konfirmasi Password" type="password" />
                </div>
            </div>
        @endif
    </div>
</div>
