<?php

namespace App\Http\Requests;

use App\Models\LearningSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LearningSessionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $session = $this->route('session');

        if ($this->user()?->hasPermission('schedules.manage')) {
            return true;
        }

        return $this->user()?->hasPermission('schedules.view') === true
            && $session instanceof LearningSession
            && $session->tenant_id === $this->user()?->tenant_id
            && $session->tutor?->user_id === $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(LearningSession::STATUSES))],
        ];
    }
}
