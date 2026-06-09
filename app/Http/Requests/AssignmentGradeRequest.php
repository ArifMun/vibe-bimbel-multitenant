<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignmentGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('learning.manage') === true;
    }

    public function rules(): array
    {
        return [
            'score' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'feedback' => ['nullable', 'string'],
        ];
    }
}
