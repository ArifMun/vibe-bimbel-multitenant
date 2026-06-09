@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 10</span>
            <h1 class="fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
            <p class="mb-0 text-secondary">{{ auth()->user()->tenant?->name ?? 'Super Admin' }} sudah aktif sebagai konteks tenant.</p>
        </div>
        <div class="dashboard-hero-actions">
            @if (auth()->user()->hasPermission('reports.view'))
                <a class="btn btn-primary" href="{{ route('reports.index') }}"><i class="bi bi-graph-up-arrow me-1"></i> Laporan</a>
            @endif
            <a class="btn btn-light" href="{{ route('profile.index') }}"><i class="bi bi-person me-1"></i> Profile</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" />
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <x-section-card title="Ringkasan Operasional" description="Pantauan cepat untuk jadwal, presensi, dan proses belajar.">
                <div class="row g-3">
                    @foreach ([
                        ['label' => 'Materi', 'value' => $learning['materials'], 'icon' => 'bi-file-earmark-text'],
                        ['label' => 'Tugas', 'value' => $learning['assignments'], 'icon' => 'bi-clipboard2-check'],
                        ['label' => 'Ujian', 'value' => $learning['exams'], 'icon' => 'bi-patch-question'],
                    ] as $item)
                        <div class="col-md-4">
                            <div class="mini-card h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="stat-icon"><i class="bi {{ $item['icon'] }}"></i></span>
                                    <span class="fw-semibold">{{ $item['label'] }}</span>
                                </div>
                                <div class="h4 fw-bold mb-0">{{ $item['value'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <div class="fw-bold mb-2">Presensi</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach (\App\Models\AttendanceRecord::STATUSES as $status => $label)
                            <span class="badge text-bg-light border">{{ $label }}: {{ $attendanceByStatus[$status] ?? 0 }}</span>
                        @endforeach
                    </div>
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-5">
            <x-section-card title="Ringkasan Keuangan" description="Nilai tagihan dan validasi pembayaran.">
                <div class="mini-card mb-3">
                    <div class="text-secondary small">Total Tagihan</div>
                    <div class="h4 fw-bold mb-0">Rp {{ number_format($billing['total'], 0, ',', '.') }}</div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="mini-card h-100">
                            <div class="text-secondary small">Lunas</div>
                            <div class="fw-bold">Rp {{ number_format($billing['paid'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mini-card h-100">
                            <div class="text-secondary small">Belum Lunas</div>
                            <div class="fw-bold">{{ $billing['unpaid'] }} tagihan</div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning border-0 mt-3 mb-0">
                    <i class="bi bi-hourglass-split me-1"></i>
                    {{ $billing['pending_confirmations'] }} bukti pembayaran menunggu validasi.
                </div>
            </x-section-card>
        </div>

        <div class="col-12">
            <x-section-card title="Jadwal Terdekat" description="Lima sesi terdekat dari semua kelas aktif.">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kelas</th>
                                <th>Mapel</th>
                                <th>Tutor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingSessions as $session)
                                <tr>
                                    <td>{{ $session->session_date?->format('d M Y') }} {{ substr($session->start_time, 0, 5) }}</td>
                                    <td>{{ $session->studyClass?->name ?? '-' }}</td>
                                    <td>{{ $session->subject?->name ?? '-' }}</td>
                                    <td>{{ $session->tutor?->name ?? '-' }}</td>
                                    <td><span class="badge text-bg-light border">{{ $session->statusLabel() }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal terdekat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>
    </div>
@endsection
