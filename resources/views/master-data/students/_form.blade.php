@csrf

<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.input name="code" label="Kode Siswa" :value="$student->code ?? null" required /></div>
    <div class="col-12 col-md-8"><x-form.input name="name" label="Nama Siswa" :value="$student->name ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="gender" label="Jenis Kelamin" :options="['male' => 'Laki-laki', 'female' => 'Perempuan']" :value="$student->gender ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.input name="birth_date" label="Tanggal Lahir" type="date" :value="isset($student) && $student->birth_date ? $student->birth_date->format('Y-m-d') : null" /></div>
    <div class="col-12 col-md-4"><x-form.input name="phone" label="Telepon" :value="$student->phone ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.select name="user_id" label="Akun User" :options="$users" :value="$student->user_id ?? null" /><small class="text-secondary d-block mt-n2">Tidak wajib dipilih. Kosongkan jika ingin membuat siswa tanpa akun login, atau isi bagian Akun Login di bawah untuk dibuatkan otomatis.</small></div>
    <div class="col-12 col-md-6"><x-form.input name="school_origin" label="Asal Sekolah" :value="$student->school_origin ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="grade_level" label="Kelas/Tingkat" :value="$student->grade_level ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="relationship" label="Hubungan Orang Tua" :value="isset($student) ? $student->parents->first()?->pivot?->relationship : null" placeholder="Ayah / Ibu / Wali" /></div>
    <div class="col-12">
        <label class="form-label">Orang Tua/Wali</label>
        @php($selectedParents = collect(old('parent_ids', isset($student) ? $student->parents->pluck('id')->all() : []))->map(fn ($id) => (string) $id)->all())
        <div class="app-card-muted p-3 @error('parent_ids') border border-danger @enderror">
            @forelse ($parents as $parentId => $parentName)
                <div class="form-check">
                    <input class="form-check-input" id="parent_{{ $parentId }}" name="parent_ids[]" type="checkbox" value="{{ $parentId }}" @checked(in_array((string) $parentId, $selectedParents, true))>
                    <label class="form-check-label" for="parent_{{ $parentId }}">{{ $parentName }}</label>
                </div>
            @empty
                <div class="text-secondary small">Belum ada data orang tua. Tambahkan orang tua terlebih dahulu jika siswa perlu ditautkan ke wali.</div>
            @endforelse
        </div>
        <small class="text-secondary">Opsional. Bisa pilih lebih dari satu orang tua/wali.</small>
        @error('parent_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        @error('parent_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    @include('master-data.partials.login-account-fields', ['linkedUser' => $student->user ?? null, 'roleLabel' => 'Siswa'])
    <div class="col-12"><x-form.textarea name="address" label="Alamat" :value="$student->address ?? null" rows="3" /></div>
    <div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $student->is_active ?? true))><label class="form-check-label" for="is_active">Siswa aktif</label></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('master-data.students.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
