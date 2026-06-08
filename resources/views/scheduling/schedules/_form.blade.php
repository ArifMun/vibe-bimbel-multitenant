@csrf
<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.select name="study_class_id" label="Kelas" :options="$classes" :value="$schedule->study_class_id ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="subject_id" label="Mapel" :options="$subjects" :value="$schedule->subject_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="tutor_id" label="Tutor" :options="$tutors" :value="$schedule->tutor_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="branch_id" label="Cabang" :options="$branches" :value="$schedule->branch_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="room_id" label="Ruangan" :options="$rooms" :value="$schedule->room_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="day_of_week" label="Hari" :options="$days" :value="$schedule->day_of_week ?? null" required /></div>
    <div class="col-12 col-md-3"><x-form.input name="start_time" label="Jam Mulai" type="time" :value="isset($schedule) ? substr($schedule->start_time, 0, 5) : null" required /></div>
    <div class="col-12 col-md-3"><x-form.input name="end_time" label="Jam Selesai" type="time" :value="isset($schedule) ? substr($schedule->end_time, 0, 5) : null" required /></div>
    <div class="col-12 col-md-3"><x-form.input name="effective_start_date" label="Mulai Berlaku" type="date" :value="isset($schedule) && $schedule->effective_start_date ? $schedule->effective_start_date->format('Y-m-d') : null" /></div>
    <div class="col-12 col-md-3"><x-form.input name="effective_end_date" label="Selesai Berlaku" type="date" :value="isset($schedule) && $schedule->effective_end_date ? $schedule->effective_end_date->format('Y-m-d') : null" /></div>
    <div class="col-12"><x-form.textarea name="notes" label="Catatan" :value="$schedule->notes ?? null" rows="3" /></div>
    <div class="col-12"><input type="hidden" name="is_active" value="0"><div class="form-check form-switch"><input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $schedule->is_active ?? true))><label class="form-check-label" for="is_active">Jadwal aktif</label></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('scheduling.schedules.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
