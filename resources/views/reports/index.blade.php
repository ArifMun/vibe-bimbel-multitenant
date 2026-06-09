@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 10</span>
            <h1 class="fw-bold mb-2">Dashboard Laporan</h1>
            <p class="mb-0 text-secondary">Rekap akademik, presensi, keuangan, dan pembelajaran dalam satu halaman.</p>
        </div>
    </div>

    <x-section-card title="Filter Laporan" class="mb-4">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('reports.index') }}">
            <div class="col-12 col-md-3">
                <label class="form-label">Tanggal Awal <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="start_date" value="{{ $filters['start_date'] }}" required>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="end_date" value="{{ $filters['end_date'] }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Kelas</label>
                <select class="form-select" name="study_class_id">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $id => $name)
                        <option value="{{ $id }}" @selected((string) $filters['study_class_id'] === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Terapkan</button>
            </div>
        </form>
    </x-section-card>

    <div class="row g-4 mb-4">
        @foreach ([
            ['label' => 'Sesi', 'value' => $summary['sessions'], 'icon' => 'bi-calendar-check', 'trend' => 'Jadwal'],
            ['label' => 'Presensi', 'value' => $summary['attendance_records'], 'icon' => 'bi-clipboard-check', 'trend' => 'Hadir'],
            ['label' => 'Pendapatan', 'value' => 'Rp '.number_format($summary['revenue'], 0, ',', '.'), 'icon' => 'bi-cash-stack', 'trend' => 'Bayar'],
            ['label' => 'Submit Tugas', 'value' => $summary['submissions'], 'icon' => 'bi-send-check', 'trend' => 'Belajar'],
        ] as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" />
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <x-section-card title="Laporan Akademik">
                <div class="mini-card mb-3">
                    <div class="text-secondary small">Sesi Selesai</div>
                    <div class="h4 fw-bold mb-0">{{ $summary['completed_sessions'] }}/{{ $summary['sessions'] }}</div>
                </div>
                <div class="mini-card">
                    <div class="text-secondary small">Rata-rata Nilai Ujian</div>
                    <div class="h4 fw-bold mb-0">{{ $summary['average_exam_score'] ?: '-' }}</div>
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-4">
            <x-section-card title="Laporan Presensi">
                <div class="d-flex flex-wrap gap-2">
                    @foreach (\App\Models\AttendanceRecord::STATUSES as $status => $label)
                        <span class="badge text-bg-light border">{{ $label }}: {{ $attendanceByStatus[$status] ?? 0 }}</span>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-4">
            <x-section-card title="Laporan Keuangan">
                <div class="mini-card mb-3">
                    <div class="text-secondary small">Total Invoice Terbit</div>
                    <div class="h4 fw-bold mb-0">Rp {{ number_format($summary['invoice_total'], 0, ',', '.') }}</div>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach (\App\Models\Invoice::STATUSES as $status => $label)
                        <span class="badge text-bg-light border">{{ $label }}: {{ $invoiceByStatus[$status] ?? 0 }}</span>
                    @endforeach
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $status => $label)
                        <span class="badge text-bg-light border">{{ $label }}: {{ $confirmationByStatus[$status] ?? 0 }}</span>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-6">
            <x-section-card title="Pembayaran Terbaru">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Invoice</th>
                                <th>Siswa</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentPayments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date?->format('d M Y') }}</td>
                                    <td>{{ $payment->invoice?->number ?? '-' }}</td>
                                    <td>{{ $payment->invoice?->student?->name ?? '-' }}</td>
                                    <td class="text-end">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada pembayaran pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>

        <div class="col-12 col-xl-6">
            <x-section-card title="Nilai Ujian Terbaru" description="Diambil dari hasil ujian dalam periode filter.">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Ujian</th>
                                <th class="text-end">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentScores as $result)
                                <tr>
                                    <td>{{ $result->student?->name ?? '-' }}</td>
                                    <td>{{ $result->exam?->title ?? '-' }}</td>
                                    <td class="text-end"><span class="badge text-bg-light border">{{ $result->score ?? '-' }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-4">Belum ada nilai ujian pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>
    </div>
@endsection
