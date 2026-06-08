<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('programs.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $programId = $this->route('program')?->id;

        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('programs', 'code')->where('tenant_id', $tenantId)->ignore($programId)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:120'],
            'fee' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
