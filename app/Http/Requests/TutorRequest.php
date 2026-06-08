<?php

namespace App\Http\Requests;

use App\Services\ProfileUserAccountService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('tutors.manage') === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $tutorId = $this->route('tutor')?->id;

        return [
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('tenant_id', $tenantId)],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tutors', 'code')->where('tenant_id', $tenantId)->ignore($tutorId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'education' => ['nullable', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'login_email' => ['nullable', 'email', 'max:255', 'unique:users,email', 'required_with:login_password'],
            'login_password' => ['nullable', 'string', 'min:8', 'confirmed', 'required_with:login_email'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $userId = $this->integer('user_id') ?: null;

            if (! app(ProfileUserAccountService::class)->isAvailable($userId, $this->route('tutor'))) {
                $validator->errors()->add('user_id', 'Akun user ini sudah tertaut ke profil lain.');
            }

            if ($userId !== null && $this->filled('login_email')) {
                $validator->errors()->add('login_email', 'Kosongkan akun user jika ingin membuat akun login baru.');
            }

            if ($this->route('tutor')?->user_id && $this->filled('login_email')) {
                $validator->errors()->add('login_email', 'Profil ini sudah tertaut ke akun login.');
            }
        });
    }
}
