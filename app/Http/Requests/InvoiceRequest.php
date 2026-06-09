<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('billing.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $invoiceId = $this->route('invoice')?->id;

        return [
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')->where('tenant_id', $tenantId)],
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')->where('tenant_id', $tenantId)],
            'number' => ['required', 'string', 'max:50', Rule::unique('invoices', 'number')->where('tenant_id', $tenantId)->ignore($invoiceId)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'integer', 'min:1'],
            'issued_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issued_date'],
            'status' => ['required', Rule::in(array_keys(Invoice::STATUSES))],
        ];
    }
}
