@csrf
<div class="row g-3">
    <div class="col-12 col-md-6"><x-form.select name="class_schedule_id" label="Jadwal Acuan" :options="$schedules" :value="$session->class_schedule_id ?? null" /></div>
    <div class="col-12 col-md-3"><x-form.input name="session_date" label="Tanggal Sesi" type="date" :value="isset($session) && $session->session_date ? $session->session_date->format('Y-m-d') : null" required /></div>
    <div class="col-12 col-md-3"><x-form.select name="status" label="Status" :options="$statuses" :value="$session->status ?? 'scheduled'" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="study_class_id" label="Kelas" :options="$classes" :value="$session->study_class_id ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="subject_id" label="Mapel" :options="$subjects" :value="$session->subject_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="tutor_id" label="Tutor" :options="$tutors" :value="$session->tutor_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="branch_id" label="Cabang" :options="$branches" :value="$session->branch_id ?? null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="room_id" label="Ruangan" :options="$rooms" :value="$session->room_id ?? null" /></div>
    <div class="col-6 col-md-2"><x-form.input name="start_time" label="Jam Mulai" type="time" :value="isset($session) ? substr($session->start_time, 0, 5) : null" required /></div>
    <div class="col-6 col-md-2"><x-form.input name="end_time" label="Jam Selesai" type="time" :value="isset($session) ? substr($session->end_time, 0, 5) : null" required /></div>
    <div class="col-12"><x-form.input name="topic" label="Topik" :value="$session->topic ?? null" /></div>
    <div class="col-12"><x-form.textarea name="notes" label="Catatan" :value="$session->notes ?? null" rows="3" /></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('scheduling.sessions.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
