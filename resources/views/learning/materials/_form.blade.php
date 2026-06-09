@csrf
<div class="row g-3">
    <div class="col-md-4"><x-form.select name="study_class_id" label="Kelas" :options="$classes" :value="$material->study_class_id ?? null" required /></div>
    <div class="col-md-4"><x-form.select name="subject_id" label="Mapel" :options="$subjects" :value="$material->subject_id ?? null" /></div>
    <div class="col-md-4"><x-form.select name="tutor_id" label="Tutor" :options="$tutors" :value="$material->tutor_id ?? null" /></div>
    <div class="col-12"><x-form.input name="title" label="Judul" :value="$material->title ?? null" required /></div>
    <div class="col-12"><x-form.textarea name="description" label="Deskripsi" :value="$material->description ?? null" rows="3" /></div>
    <div class="col-md-4"><x-form.input name="published_date" label="Tanggal Publish" type="date" :value="isset($material) && $material->published_date ? $material->published_date->format('Y-m-d') : now()->toDateString()" /></div>
    <div class="col-md-4"><x-form.input name="file" label="File Materi" type="file" /></div>
    <div class="col-md-4"><x-form.input name="external_url" label="Link Eksternal" type="url" :value="$material->external_url ?? null" /></div>
    <div class="col-12"><input type="hidden" name="is_published" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $material->is_published ?? true))><label class="form-check-label" for="is_published">Publish</label></div></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="{{ route('learning.materials.index') }}">Kembali</a></div>
