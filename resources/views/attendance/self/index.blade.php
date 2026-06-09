@extends('layouts.app')
@section('title', 'Presensi Saya')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 7</span><h1 class="fw-bold mb-2">Presensi Saya</h1><p class="mb-0 text-secondary">{{ $student->name }} dapat melakukan presensi sesuai radius cabang sesi hari ini.</p></div></div>
    @if (session('success'))<div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger border-0 shadow-sm"><i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}</div>@endif
    <x-section-card title="Sesi Hari Ini">
        <div class="row g-3">
            @forelse ($sessions as $session)
                @php($record = $session->attendanceRecords->first())
                @php($canAttend = $session->status === 'ongoing')
                <div class="col-12 col-xl-6">
                    <div class="mini-card h-100">
                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                            <div><div class="fw-bold">{{ $session->studyClass?->name }}</div><small class="text-secondary">{{ $session->subject?->name ?? 'Mapel belum ditentukan' }} - {{ substr($session->start_time, 0, 5) }} sampai {{ substr($session->end_time, 0, 5) }}</small></div>
                            <div class="d-flex flex-wrap gap-2 justify-content-end">
                                <span class="badge {{ $canAttend ? 'text-bg-primary' : 'text-bg-light border' }}">{{ $session->statusLabel() }}</span>
                                @if ($record)<span class="badge text-bg-success">Sudah presensi</span>@else<span class="badge text-bg-light border">Belum presensi</span>@endif
                            </div>
                        </div>
                        <div class="small text-secondary mb-1">{{ $session->topic ?? 'Tanpa topik' }}</div>
                        <div class="small text-secondary mb-3">{{ $session->branch?->name ?? 'Cabang belum ditentukan' }} · Radius {{ $session->branch?->attendance_radius_meters ?? 100 }} m</div>
                        @if ($record)
                            <div class="alert alert-success py-2 mb-0">Presensi {{ $record->checked_in_at?->format('H:i') }}. Jarak {{ $record->distance_meters ?? '-' }} m.</div>
                        @elseif (! $canAttend)
                            <div class="alert alert-warning py-2 mb-0">Presensi belum dibuka. Admin/tutor harus mengubah status sesi menjadi Berlangsung.</div>
                        @else
                            <form method="POST" action="{{ route('attendance.self.store', $session) }}" class="self-attendance-form">
                                @csrf
                                <input type="hidden" name="latitude">
                                <input type="hidden" name="longitude">
                                <button class="btn btn-primary" type="button" data-attendance-button><i class="bi bi-geo-alt me-1"></i> Presensi dengan Lokasi</button>
                                <span class="badge text-bg-light border ms-2" data-attendance-status>Menunggu lokasi</span>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12"><x-empty-state icon="bi-calendar-check" title="Tidak ada sesi hari ini" /></div>
            @endforelse
        </div>
    </x-section-card>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.self-attendance-form').forEach((form) => {
                const button = form.querySelector('[data-attendance-button]');
                const status = form.querySelector('[data-attendance-status]');
                const latitude = form.querySelector('input[name="latitude"]');
                const longitude = form.querySelector('input[name="longitude"]');

                button?.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        status.textContent = 'Geolocation tidak tersedia';

                        return;
                    }

                    status.textContent = 'Mengambil lokasi...';
                    button.disabled = true;
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            latitude.value = position.coords.latitude.toFixed(7);
                            longitude.value = position.coords.longitude.toFixed(7);
                            status.textContent = 'Lokasi didapat, mengirim...';
                            form.submit();
                        },
                        () => {
                            status.textContent = 'Lokasi tidak dapat diambil';
                            button.disabled = false;
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                        },
                    );
                });
            });
        });
    </script>
@endpush
