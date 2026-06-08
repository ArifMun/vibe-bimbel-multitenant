@csrf

<div class="row g-3">
    <div class="col-12 col-md-6">
        <x-form.input name="name" label="Nama Tenant" :value="$tenant->name ?? null" required />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="slug" label="Slug" :value="$tenant->slug ?? null" placeholder="otomatis dari nama jika kosong" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="email" label="Email" type="email" :value="$tenant->email ?? null" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="phone" label="Telepon" :value="$tenant->phone ?? null" />
    </div>
    <div class="col-12">
        <x-form.textarea name="address" label="Alamat" :value="$tenant->address ?? null" rows="3" />
    </div>
    <div class="col-12 col-md-4">
        <x-form.input name="attendance_radius_meters" label="Radius Default Presensi" type="number" min="10" max="1000" :value="$tenant->attendance_radius_meters ?? 100" required />
    </div>
    <div class="col-12 col-md-4">
        <x-form.input name="latitude" label="Latitude" type="number" step="0.0000001" :value="$tenant->latitude ?? null" />
    </div>
    <div class="col-12 col-md-4">
        <x-form.input name="longitude" label="Longitude" type="number" step="0.0000001" :value="$tenant->longitude ?? null" />
    </div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $tenant->is_active ?? true))>
            <label class="form-check-label" for="is_active">Tenant aktif</label>
        </div>
    </div>
</div>

@if (! isset($tenant))
    <div class="app-card-muted p-3 mt-4">
        <div class="fw-bold mb-2">Admin Bimbel Awal</div>
        <p class="text-secondary small mb-3">Opsional. Jika diisi, sistem membuat user admin tenant dan memberi role admin-bimbel.</p>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <x-form.input name="admin_name" label="Nama Admin" />
            </div>
            <div class="col-12 col-md-4">
                <x-form.input name="admin_email" label="Email Admin" type="email" />
            </div>
            <div class="col-12 col-md-4">
                <x-form.input name="admin_password" label="Password Admin" type="password" />
            </div>
            <div class="col-12 col-md-4">
                <x-form.input name="admin_password_confirmation" label="Konfirmasi Password" type="password" />
            </div>
        </div>
    </div>
@endif

<div class="d-flex flex-wrap gap-2 mt-4">
    <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button>
    <a class="btn btn-light" href="{{ route('platform.tenants.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>
