<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('learning.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')->where('tenant_id', $tenantId)],
            'score' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'feedback' => ['nullable', 'string'],
        ];
    }
}
