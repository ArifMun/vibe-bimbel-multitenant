<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentConfirmationRequest;
use App\Http\Requests\PaymentConfirmationReviewRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentConfirmation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentConfirmationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $confirmations = PaymentConfirmation::query()
            ->with(['invoice.student', 'submitter', 'reviewer'])
            ->forCurrentTenant()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('billing.confirmations.index', compact('confirmations', 'status'));
    }

    public function create(Invoice $invoice): View
    {
        $this->ensureConnectedInvoice($invoice);
        abort_if(in_array($invoice->status, ['paid', 'cancelled'], true), 422, 'Tagihan ini tidak menerima bukti pembayaran baru.');
        $invoice->load(['student', 'payments']);

        return view('billing.confirmations.create', [
            'invoice' => $invoice,
            'methods' => Payment::METHODS,
        ]);
    }

    public function store(PaymentConfirmationRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->ensureConnectedInvoice($invoice);
        abort_if(in_array($invoice->status, ['paid', 'cancelled'], true), 422, 'Tagihan ini tidak menerima bukti pembayaran baru.');
        $data = $request->validated();
        $proofPath = $request->file('proof')->store('payment-proofs', 'public');

        PaymentConfirmation::query()->create([
            'tenant_id' => $request->user()->tenant_id,
            'invoice_id' => $invoice->id,
            'submitted_by' => $request->user()->id,
            'payment_date' => $data['payment_date'],
            'amount' => $data['amount'],
            'method' => $data['method'],
            'reference' => $data['reference'] ?? null,
            'proof_path' => $proofPath,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('billing.portal.index')->with('success', 'Bukti pembayaran berhasil diupload dan menunggu validasi admin.');
    }

    public function review(PaymentConfirmationReviewRequest $request, PaymentConfirmation $confirmation): RedirectResponse
    {
        $this->ensureCurrentTenant($confirmation);
        abort_if($confirmation->status !== 'pending', 422, 'Bukti pembayaran ini sudah divalidasi.');

        DB::transaction(function () use ($request, $confirmation): void {
            $data = $request->validated();
            $confirmation->update([
                'status' => $data['decision'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'rejection_reason' => $data['decision'] === 'rejected' ? $data['rejection_reason'] : null,
            ]);

            if ($data['decision'] === 'approved') {
                $payment = $confirmation->invoice->payments()->create([
                    'tenant_id' => $request->user()->tenant_id,
                    'recorded_by' => $request->user()->id,
                    'number' => 'PAY-'.$confirmation->id.'-'.now()->format('YmdHis'),
                    'payment_date' => $confirmation->payment_date,
                    'amount' => $confirmation->amount,
                    'method' => $confirmation->method,
                    'reference' => $confirmation->reference,
                    'notes' => 'Dibuat dari validasi bukti pembayaran #'.$confirmation->id,
                ]);

                $payment->invoice->refreshPaymentStatus();
            }

            if ($data['decision'] === 'rejected') {
                $confirmation->invoice->refreshPaymentStatus();
            }
        });

        return redirect()->route('billing.confirmations.index')->with('success', 'Validasi bukti pembayaran berhasil disimpan.');
    }

    private function ensureConnectedInvoice(Invoice $invoice): void
    {
        abort_if($invoice->tenant_id !== auth()->user()?->tenant_id, 404);

        $user = auth()->user();
        $isStudentInvoice = $user?->student?->id === $invoice->student_id;
        $isParentInvoice = $user?->parentProfile
            ? $user->parentProfile->students()->where('students.id', $invoice->student_id)->exists()
            : false;

        abort_if(! $isStudentInvoice && ! $isParentInvoice, 403);
    }

    private function ensureCurrentTenant(PaymentConfirmation $confirmation): void
    {
        abort_if($confirmation->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
