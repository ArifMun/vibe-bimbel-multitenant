<?php

namespace App\Http\Requests;

use App\Models\AttendanceRecord;
use App\Models\LearningSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AttendanceRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('attendance.manage') === true;
    }

    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'learning_session_id' => ['required', 'integer', Rule::exists('learning_sessions', 'id')->where('tenant_id', $tenantId)],
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')->where('tenant_id', $tenantId)],
            'status' => ['required', Rule::in(array_keys(AttendanceRecord::STATUSES))],
            'checked_in_at' => ['nullable', 'date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $sessionId = $this->integer('learning_session_id') ?: null;
            $studentId = $this->integer('student_id') ?: null;

            if (! $sessionId || ! $studentId) {
                return;
            }

            $isParticipant = LearningSession::query()
                ->where('id', $sessionId)
                ->where('tenant_id', $this->user()?->tenant_id)
                ->whereHas('studyClass.students', fn ($query) => $query->where('students.id', $studentId))
                ->exists();

            if (! $isParticipant) {
                $validator->errors()->add('student_id', 'Siswa ini bukan peserta kelas pada sesi yang dipilih.');
            }
        });
    }
}
