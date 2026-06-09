@extends('layouts.app')
@section('title', 'Upload Bukti Pembayaran')
@section('content')
    <div class="dashboard-hero mb-4"><div><span class="badge text-bg-primary mb-3">Modul 8</span><h1 class="fw-bold mb-2">Upload Bukti Pembayaran</h1><p class="mb-0 text-secondary">{{ $invoice->number }} · Sisa Rp {{ number_format($invoice->remainingAmount(), 0, ',', '.') }}</p></div></div>
    <x-section-card title="Form Bukti Pembayaran">
        <form method="POST" action="{{ route('billing.confirmations.store', $invoice) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-4"><x-form.input name="payment_date" label="Tanggal Bayar" type="date" :value="now()->toDateString()" required /></div>
                <div class="col-12 col-md-4"><x-form.input name="amount" label="Nominal Bayar" type="number" min="1" :value="$invoice->remainingAmount()" required /></div>
                <div class="col-12 col-md-4"><x-form.select name="method" label="Metode" :options="$methods" value="transfer" required /></div>
                <div class="col-12 col-md-6"><x-form.input name="reference" label="Referensi" placeholder="No transfer / rekening / keterangan bank" /></div>
                <div class="col-12 col-md-6"><x-form.input name="proof" label="File Bukti" type="file" accept=".jpg,.jpeg,.png,.pdf" required /></div>
                <div class="col-12"><x-form.textarea name="notes" label="Catatan" rows="3" /></div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i> Kirim Bukti</button><a class="btn btn-light" href="{{ route('billing.portal.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
        </form>
    </x-section-card>
@endsection
