@csrf
<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.input name="code" label="Kode Mapel" :value="$subject->code ?? null" required /></div>
    <div class="col-12 col-md-8"><x-form.input name="name" label="Nama Mapel" :value="$subject->name ?? null" required /></div>
    <div class="col-12"><x-form.select name="program_id" label="Program" :options="$programs" :value="$subject->program_id ?? null" /></div>
    <div class="col-12"><x-form.textarea name="description" label="Deskripsi" :value="$subject->description ?? null" rows="3" /></div>
    <div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $subject->is_active ?? true))><label class="form-check-label" for="is_active">Mapel aktif</label></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('academic.subjects.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
