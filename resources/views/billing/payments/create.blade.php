@extends('layouts.app')
@section('title', 'Catat Pembayaran')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 8</span><h1 class="fw-bold mb-2">Catat Pembayaran</h1><p class="mb-0 text-secondary">{{ $invoice->number }} · Sisa Rp {{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</p></div></div>
    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <x-section-card title="Form Pembayaran">
                <form method="POST" action="{{ route('billing.payments.store', $invoice) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6"><x-form.input name="number" label="Nomor Pembayaran" :value="$defaultNumber" required /></div>
                        <div class="col-12 col-md-6"><x-form.input name="payment_date" label="Tanggal Bayar" type="date" :value="now()->toDateString()" required /></div>
                        <div class="col-12 col-md-6"><x-form.input name="amount" label="Nominal Bayar" type="number" min="1" :value="$invoice->remainingAmount()" required /></div>
                        <div class="col-12 col-md-6"><x-form.select name="method" label="Metode" :options="$methods" value="cash" required /></div>
                        <div class="col-12"><x-form.input name="reference" label="Referensi" placeholder="No transfer / catatan kasir" /></div>
                        <div class="col-12"><x-form.textarea name="notes" label="Catatan" rows="3" /></div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan Pembayaran</button><a class="btn btn-light" href="{{ route('billing.invoices.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
                </form>
            </x-section-card>
        </div>
        <div class="col-12 col-xl-5">
            <x-section-card title="Riwayat Pembayaran">
                @forelse ($invoice->payments as $payment)
                    <div class="mini-card mb-2"><div class="d-flex justify-content-between gap-2"><div><div class="fw-semibold">{{ $payment->number }}</div><small class="text-secondary">{{ $payment->payment_date?->format('d M Y') }} · {{ $payment->methodLabel() }}</small></div><div class="text-end"><div>Rp {{ number_format($payment->amount, 0, ',', '.') }}</div><form method="POST" action="{{ route('billing.payments.destroy', $payment) }}" onsubmit="return confirm('Hapus pembayaran ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger p-0" type="submit">Hapus</button></form></div></div></div>
                @empty
                    <x-empty-state icon="bi-cash-coin" title="Belum ada pembayaran" />
                @endforelse
            </x-section-card>
        </div>
    </div>
@endsection
