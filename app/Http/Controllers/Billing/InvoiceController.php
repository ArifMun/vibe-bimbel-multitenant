<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $invoices = Invoice::query()
            ->with(['student', 'program', 'payments'])
            ->forCurrentTenant()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('number', 'like', '%'.$search.'%')
                ->orWhere('title', 'like', '%'.$search.'%')
                ->orWhereHas('student', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('billing.invoices.index', compact('invoices', 'search'));
    }

    public function create(): View
    {
        return view('billing.invoices.create', $this->formData());
    }

    public function store(InvoiceRequest $request): RedirectResponse
    {
        Invoice::query()->create($request->validated());

        return redirect()->route('billing.invoices.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function edit(Invoice $invoice): View
    {
        $this->ensureCurrentTenant($invoice);

        return view('billing.invoices.edit', array_merge($this->formData(), ['invoice' => $invoice]));
    }

    public function update(InvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->ensureCurrentTenant($invoice);
        $invoice->update($request->validated());
        $invoice->refreshPaymentStatus();

        return redirect()->route('billing.invoices.index')->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->ensureCurrentTenant($invoice);
        $invoice->delete();

        return redirect()->route('billing.invoices.index')->with('success', 'Tagihan berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'statuses' => Invoice::STATUSES,
            'students' => Student::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->all(),
            'programs' => Program::query()->forCurrentTenant()->orderBy('name')->pluck('name', 'id')->prepend('Belum ditentukan', '')->all(),
        ];
    }

    private function ensureCurrentTenant(Invoice $invoice): void
    {
        abort_if($invoice->tenant_id !== auth()->user()?->tenant_id, 404);
    }
}
