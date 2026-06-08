@extends('layouts.app')

@section('title', 'Invoice')

@section('content')
    <x-page-header title="Invoice" description="Printable invoice layout for billing modules.">
        <div class="d-flex gap-2"><button class="btn btn-light"><i class="bi bi-printer me-1"></i> Print</button><button class="btn btn-primary"><i class="bi bi-send me-1"></i> Send</button></div>
    </x-page-header>

    <div class="invoice-box">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-4 mb-5">
            <div><h2 class="fw-bold">Laravel Admin</h2><p class="text-secondary mb-0">Jl. Sudirman No. 10<br>Jakarta, Indonesia</p></div>
            <div class="text-md-end"><div class="text-secondary">Invoice</div><h1 class="h3 fw-bold">INV-2048</h1><x-status-badge status="Pending" /></div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-6"><div class="mini-card"><div class="text-secondary small">Bill To</div><div class="fw-semibold">Acme Studio</div><div>billing@acme.test</div></div></div>
            <div class="col-md-6"><div class="mini-card"><div class="text-secondary small">Due Date</div><div class="fw-semibold">June 12, 2026</div><div>Payment terms: Net 14</div></div></div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    @foreach ([['Admin Dashboard Setup', 1, '$1,200', '$1,200'], ['Customization Hours', 8, '$85', '$680'], ['Support Retainer', 1, '$420', '$420']] as $item)
                        <tr><td class="fw-semibold">{{ $item[0] }}</td><td>{{ $item[1] }}</td><td>{{ $item[2] }}</td><td class="text-end">{{ $item[3] }}</td></tr>
                    @endforeach
                </tbody>
                <tfoot><tr><th colspan="3" class="text-end">Grand Total</th><th class="text-end">$2,300</th></tr></tfoot>
            </table>
        </div>
    </div>
@endsection
