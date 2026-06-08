<?php

namespace App\Http\Requests;

use App\Models\ParentProfile;
use App\Services\ProfileUserAccountService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('students.manage') === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $studentId = $this->route('student')?->id;
        $parentIds = ParentProfile::query()->forCurrentTenant()->pluck('id')->all();

        return [
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('tenant_id', $tenantId)],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'code')->where('tenant_id', $tenantId)->ignore($studentId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'school_origin' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:100'],
            'parent_ids' => ['nullable', 'array'],
            'parent_ids.*' => ['integer', Rule::in($parentIds)],
            'relationship' => ['nullable', 'string', 'max:100'],
            'is_active' => ['required', 'boolean'],
            'login_email' => ['nullable', 'email', 'max:255', 'unique:users,email', 'required_with:login_password'],
            'login_password' => ['nullable', 'string', 'min:8', 'confirmed', 'required_with:login_email'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $userId = $this->integer('user_id') ?: null;

            if (! app(ProfileUserAccountService::class)->isAvailable($userId, $this->route('student'))) {
                $validator->errors()->add('user_id', 'Akun user ini sudah tertaut ke profil lain.');
            }

            if ($userId !== null && $this->filled('login_email')) {
                $validator->errors()->add('login_email', 'Kosongkan akun user jika ingin membuat akun login baru.');
            }

            if ($this->route('student')?->user_id && $this->filled('login_email')) {
                $validator->errors()->add('login_email', 'Profil ini sudah tertaut ke akun login.');
            }
        });
    }
}
