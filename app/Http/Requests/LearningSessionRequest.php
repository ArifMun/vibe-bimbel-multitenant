<?php

namespace App\Http\Requests;

use App\Models\LearningSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LearningSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('schedules.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'class_schedule_id' => ['nullable', 'integer', Rule::exists('class_schedules', 'id')->where('tenant_id', $tenantId)],
            'study_class_id' => ['required', 'integer', Rule::exists('study_classes', 'id')->where('tenant_id', $tenantId)],
            'subject_id' => ['nullable', 'integer', Rule::exists('subjects', 'id')->where('tenant_id', $tenantId)],
            'tutor_id' => ['nullable', 'integer', Rule::exists('tutors', 'id')->where('tenant_id', $tenantId)],
            'room_id' => ['nullable', 'integer', Rule::exists('rooms', 'id')->where('tenant_id', $tenantId)],
            'branch_id' => ['nullable', 'integer', Rule::exists('branches', 'id')->where('tenant_id', $tenantId)],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', Rule::in(array_keys(LearningSession::STATUSES))],
            'topic' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
