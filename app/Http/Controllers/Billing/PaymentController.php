<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    public function create(Invoice $invoice): View
    {
        $this->ensureCurrentTenant($invoice);
        $invoice->load(['student', 'payments']);

        return view('billing.payments.create', [
            'invoice' => $invoice,
            'methods' => Payment::METHODS,
            'defaultNumber' => 'PAY-'.now()->format('Ymd-His'),
        ]);
    }

    public function store(PaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->ensureCurrentTenant($invoice);
        $invoice->payments()->create([
            ...$request->validated(),
            'tenant_id' => $request->user()->tenant_id,
            'recorded_by' => $request->user()->id,
        ]);
        $invoice->refreshPaymentStatus();

        return redirect()->route('billing.invoices.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $this->ensureCurrentTenant($payment->invoice);
        $invoice = $payment->invoice;
        $payment->delete();
        $invoice->refreshPaymentStatus();

        return redirect()->route('billing.invoices.index')->with('success', 'Pembayaran berhasil dihapus.');
    }

    private function ensureCurrentTenant(Invoice $invoice): void
    {
        abort_if($invoice->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
