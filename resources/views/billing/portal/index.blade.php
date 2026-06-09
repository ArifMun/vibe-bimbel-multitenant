@extends('layouts.app')

@section('title', 'Tagihan Saya')

@section('content')
    <div class="dashboard-hero mb-4">
        <div>
            <span class="badge text-bg-primary mb-3">Modul 8</span>
            <h1 class="fw-bold mb-2">Tagihan Saya</h1>
            <p class="mb-0 text-secondary">Lihat tagihan, upload bukti, dan pantau riwayat validasi pembayaran.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
    @endif

    <x-section-card title="Daftar Tagihan">
        <div class="row g-3">
            @forelse ($invoices as $invoice)
                @php
                    $statusClass = [
                        'unpaid' => 'text-bg-danger',
                        'partial' => 'text-bg-warning',
                        'paid' => 'text-bg-success',
                        'cancelled' => 'text-bg-secondary',
                    ][$invoice->status] ?? 'text-bg-light';
                    $pendingConfirmation = $invoice->paymentConfirmations->firstWhere('status', 'pending');
                    $rejectedConfirmation = $invoice->paymentConfirmations->firstWhere('status', 'rejected');
                    $canUploadProof = ! in_array($invoice->status, ['paid', 'cancelled'], true) && ! $pendingConfirmation;
                    $uploadLabel = $rejectedConfirmation ? 'Upload Ulang Bukti' : 'Upload Bukti';
                @endphp
                <div class="col-12 col-xl-6">
                    <div class="mini-card h-100">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                            <div>
                                <div class="fw-bold">{{ $invoice->title }}</div>
                                <small class="text-secondary">{{ $invoice->number }} · {{ $invoice->student?->name }}</small>
                            </div>
                            <span class="badge {{ $statusClass }}">{{ $invoice->statusLabel() }}</span>
                        </div>

                        <div class="row g-2 small">
                            <div class="col-6"><span class="text-secondary">Total</span><div class="fw-semibold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div></div>
                            <div class="col-6"><span class="text-secondary">Sisa</span><div class="fw-semibold">Rp {{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</div></div>
                            <div class="col-6"><span class="text-secondary">Jatuh tempo</span><div>{{ $invoice->due_date?->format('d M Y') ?? '-' }}</div></div>
                            <div class="col-6"><span class="text-secondary">Dibayar</span><div>Rp {{ number_format($invoice->paidAmount(), 0, ',', '.') }}</div></div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @if ($canUploadProof)
                                <a class="btn btn-sm {{ $rejectedConfirmation ? 'btn-warning' : 'btn-primary' }}" href="{{ route('billing.confirmations.create', $invoice) }}">
                                    <i class="bi bi-upload me-1"></i> {{ $uploadLabel }}
                                </a>
                            @elseif ($pendingConfirmation)
                                <span class="badge text-bg-warning">Bukti sedang divalidasi</span>
                            @endif
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <div class="fw-semibold small mb-2">Riwayat Bukti Pembayaran</div>
                            @forelse ($invoice->paymentConfirmations->take(3) as $confirmation)
                                @php($confirmationClass = ['pending' => 'text-bg-warning', 'approved' => 'text-bg-success', 'rejected' => 'text-bg-danger'][$confirmation->status] ?? 'text-bg-light')
                                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                                    <div>
                                        <span class="badge {{ $confirmationClass }}">{{ $confirmation->statusLabel() }}</span>
                                        <small class="text-secondary ms-1">{{ $confirmation->payment_date?->format('d M Y') }} · Rp {{ number_format($confirmation->amount, 0, ',', '.') }}</small>
                                        @if ($confirmation->rejection_reason)
                                            <div><small class="text-danger">Alasan: {{ $confirmation->rejection_reason }}</small></div>
                                        @endif
                                    </div>
                                    @if ($confirmation->proofUrl())
                                        <a class="btn btn-sm btn-light" href="{{ $confirmation->proofUrl() }}" target="_blank" rel="noopener">
                                            <i class="bi bi-file-earmark me-1"></i> Bukti
                                        </a>
                                    @endif
                                </div>
                            @empty
                                <small class="text-secondary">Belum ada bukti pembayaran yang diupload.</small>
                            @endforelse
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><x-empty-state icon="bi-wallet2" title="Belum ada tagihan" /></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $invoices->links() }}</div>
    </x-section-card>
@endsection
