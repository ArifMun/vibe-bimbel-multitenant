@csrf

<div class="row g-3">
    <div class="col-12 col-md-6">
        <x-form.input name="name" label="Nama User" :value="$managedUser->name ?? null" required />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="email" label="Email" type="email" :value="$managedUser->email ?? null" required />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="password" label="Password" type="password" placeholder="{{ isset($managedUser) ? 'Kosongkan jika tidak diganti' : 'Minimal 8 karakter' }}" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.input name="password_confirmation" label="Konfirmasi Password" type="password" />
    </div>
    <div class="col-12 col-md-6">
        <x-form.select name="role_slug" label="Role" :options="$roles" :value="isset($managedUser) ? $managedUser->roles->first()?->slug : null" />
    </div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $managedUser->is_active ?? true))>
            <label class="form-check-label" for="is_active">User aktif</label>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button>
    <a class="btn btn-light" href="{{ route('master-data.users.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>
