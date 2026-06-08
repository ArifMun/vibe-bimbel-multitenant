<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlatformTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tenantId = $this->route('tenant')?->id;
        $isCreating = $tenantId === null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('tenants', 'slug')->ignore($tenantId)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:1000'],
            'attendance_radius_meters' => ['required', 'integer', 'min:10', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_active' => ['required', 'boolean'],
            'admin_name' => [$isCreating ? 'nullable' : 'prohibited', 'string', 'max:255', 'required_with:admin_email,admin_password'],
            'admin_email' => [$isCreating ? 'nullable' : 'prohibited', 'email', 'max:255', 'unique:users,email', 'required_with:admin_name,admin_password'],
            'admin_password' => [$isCreating ? 'nullable' : 'prohibited', 'string', 'min:8', 'confirmed', 'required_with:admin_name,admin_email'],
        ];
    }
}
