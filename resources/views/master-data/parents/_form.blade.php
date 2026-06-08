@csrf

<div class="row g-3">
    <div class="col-12 col-md-6"><x-form.input name="name" label="Nama Orang Tua" :value="$parent->name ?? null" required /></div>
    <div class="col-12 col-md-6"><x-form.select name="user_id" label="Akun User" :options="$users" :value="$parent->user_id ?? null" /><small class="text-secondary d-block mt-n2">Tidak wajib dipilih. Kosongkan jika ingin membuat orang tua tanpa akun login, atau isi bagian Akun Login di bawah untuk dibuatkan otomatis.</small></div>
    <div class="col-12 col-md-6"><x-form.input name="phone" label="Telepon" :value="$parent->phone ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="email" label="Email" type="email" :value="$parent->email ?? null" /></div>
    @include('master-data.partials.login-account-fields', ['linkedUser' => $parent->user ?? null, 'roleLabel' => 'Orang Tua'])
    <div class="col-12"><x-form.textarea name="address" label="Alamat" :value="$parent->address ?? null" rows="3" /></div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $parent->is_active ?? true))><label class="form-check-label" for="is_active">Orang tua aktif</label></div>
    </div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('master-data.parents.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
