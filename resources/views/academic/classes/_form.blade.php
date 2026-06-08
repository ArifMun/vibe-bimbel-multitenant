@csrf
<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.input name="code" label="Kode Kelas" :value="$class->code ?? null" required /></div>
    <div class="col-12 col-md-8"><x-form.input name="name" label="Nama Kelas" :value="$class->name ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="program_id" label="Program" :options="$programs" :value="$class->program_id ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="branch_id" label="Cabang" :options="$branches" :value="$class->branch_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="room_id" label="Ruangan" :options="$rooms" :value="$class->room_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.input name="start_date" label="Tanggal Mulai" type="date" :value="isset($class) && $class->start_date ? $class->start_date->format('Y-m-d') : null" /></div>
    <div class="col-12 col-md-4"><x-form.input name="end_date" label="Tanggal Selesai" type="date" :value="isset($class) && $class->end_date ? $class->end_date->format('Y-m-d') : null" /></div>
    <div class="col-12 col-md-4"><x-form.input name="capacity" label="Kapasitas" type="number" min="1" :value="$class->capacity ?? 1" required /></div>
    <div class="col-12">
        <label class="form-label">Peserta Kelas</label>
        @php($selectedStudents = collect(old('student_ids', isset($class) ? $class->students->pluck('id')->all() : []))->map(fn ($id) => (string) $id)->all())
        <div class="app-card-muted p-3 @error('student_ids') border border-danger @enderror">
            @forelse ($students as $studentId => $studentName)
                <div class="form-check">
                    <input class="form-check-input" id="student_{{ $studentId }}" name="student_ids[]" type="checkbox" value="{{ $studentId }}" @checked(in_array((string) $studentId, $selectedStudents, true))>
                    <label class="form-check-label" for="student_{{ $studentId }}">{{ $studentName }}</label>
                </div>
            @empty
                <div class="text-secondary small">Belum ada data siswa. Tambahkan siswa terlebih dahulu sebelum mengisi peserta kelas.</div>
            @endforelse
        </div>
        <small class="text-secondary">Opsional. Siswa yang dipilih akan melihat sesi kelas ini di Presensi Saya.</small>
        @error('student_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        @error('student_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $class->is_active ?? true))><label class="form-check-label" for="is_active">Kelas aktif</label></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('academic.classes.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
