<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LearningMaterialRequest extends FormRequest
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
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:8192'],
            'external_url' => ['nullable', 'url', 'max:255'],
            'published_date' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
