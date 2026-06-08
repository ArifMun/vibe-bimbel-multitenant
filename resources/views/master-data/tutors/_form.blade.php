@csrf

<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.input name="code" label="Kode Tutor" :value="$tutor->code ?? null" required /></div>
    <div class="col-12 col-md-8"><x-form.input name="name" label="Nama Tutor" :value="$tutor->name ?? null" required /></div>
    <div class="col-12 col-md-6"><x-form.select name="user_id" label="Akun User" :options="$users" :value="$tutor->user_id ?? null" /><small class="text-secondary d-block mt-n2">Tidak wajib dipilih. Kosongkan jika ingin membuat tutor tanpa akun login, atau isi bagian Akun Login di bawah untuk dibuatkan otomatis.</small></div>
    <div class="col-12 col-md-6"><x-form.input name="phone" label="Telepon" :value="$tutor->phone ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="education" label="Pendidikan" :value="$tutor->education ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="specialization" label="Spesialisasi" :value="$tutor->specialization ?? null" /></div>
    @include('master-data.partials.login-account-fields', ['linkedUser' => $tutor->user ?? null, 'roleLabel' => 'Tutor'])
    <div class="col-12"><x-form.textarea name="address" label="Alamat" :value="$tutor->address ?? null" rows="3" /></div>
    <div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $tutor->is_active ?? true))><label class="form-check-label" for="is_active">Tutor aktif</label></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('master-data.tutors.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
