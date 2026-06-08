@csrf
<div class="row g-3">
    <div class="col-12 col-md-6"><x-form.select name="learning_session_id" label="Sesi" :options="$sessions" :value="$record->learning_session_id ?? null" required /></div>
    <div class="col-12 col-md-6"><x-form.select name="student_id" label="Siswa" :options="$students" :value="$record->student_id ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="status" label="Status" :options="$statuses" :value="$record->status ?? 'present'" required /></div>
    <div class="col-12 col-md-4"><x-form.input name="checked_in_at" label="Waktu Presensi" type="datetime-local" :value="isset($record) && $record->checked_in_at ? $record->checked_in_at->format('Y-m-d\TH:i') : null" /></div>
    <div class="col-12 col-md-4 d-flex align-items-end"><button class="btn btn-light w-100 mb-3" id="attendanceUseLocation" type="button"><i class="bi bi-geo-alt me-1"></i> Ambil Lokasi Saya</button></div>
    <div class="col-12 col-md-6"><x-form.input name="latitude" label="Latitude" type="number" step="0.0000001" :value="$record->latitude ?? null" /></div>
    <div class="col-12 col-md-6"><x-form.input name="longitude" label="Longitude" type="number" step="0.0000001" :value="$record->longitude ?? null" /></div>
    <div class="col-12"><span class="badge text-bg-light border" id="attendanceLocationStatus">{{ isset($record) && $record->distance_meters !== null ? 'Jarak '.$record->distance_meters.' m' : 'Koordinat opsional untuk presensi manual' }}</span></div>
    <div class="col-12"><x-form.textarea name="notes" label="Catatan" :value="$record->notes ?? null" rows="3" /></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('attendance.records.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const button = document.getElementById('attendanceUseLocation');
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const status = document.getElementById('attendanceLocationStatus');

                button?.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        status.textContent = 'Browser tidak mendukung geolocation';

                        return;
                    }

                    status.textContent = 'Mengambil lokasi...';
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            latitudeInput.value = position.coords.latitude.toFixed(7);
                            longitudeInput.value = position.coords.longitude.toFixed(7);
                            status.textContent = 'Lokasi berhasil diambil';
                        },
                        () => {
                            status.textContent = 'Lokasi tidak dapat diambil';
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                        },
                    );
                });
            });
        </script>
    @endpush
@endonce
