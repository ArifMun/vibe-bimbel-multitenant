<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('learning.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'study_class_id' => ['required', 'integer', Rule::exists('study_classes', 'id')->where('tenant_id', $tenantId)],
            'subject_id' => ['nullable', 'integer', Rule::exists('subjects', 'id')->where('tenant_id', $tenantId)],
            'tutor_id' => ['nullable', 'integer', Rule::exists('tutors', 'id')->where('tenant_id', $tenantId)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'exam_at' => ['nullable', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
