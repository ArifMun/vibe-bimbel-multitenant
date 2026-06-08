<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('programs.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $subjectId = $this->route('subject')?->id;

        return [
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')->where('tenant_id', $tenantId)],
            'code' => ['required', 'string', 'max:50', Rule::unique('subjects', 'code')->where('tenant_id', $tenantId)->ignore($subjectId)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
