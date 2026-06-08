<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlatformTenantRequest;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $search = $request->string('search')->toString();

        $tenants = Tenant::query()
            ->withCount(['branches', 'users'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('platform.tenants.index', [
            'search' => $search,
            'tenants' => $tenants,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        return view('platform.tenants.create');
    }

    public function store(PlatformTenantRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $tenant = Tenant::query()->create([
                'name' => $data['name'],
                'slug' => $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name']),
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'attendance_radius_meters' => $data['attendance_radius_meters'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'is_active' => $data['is_active'],
            ]);

            app(RolePermissionSeeder::class)->run();

            if (! empty($data['admin_email'])) {
                $admin = User::query()->create([
                    'tenant_id' => $tenant->id,
                    'name' => $data['admin_name'],
                    'email' => $data['admin_email'],
                    'password' => $data['admin_password'],
                    'is_active' => true,
                ]);

                $admin->assignRole('admin-bimbel');
            }
        });

        return redirect()
            ->route('platform.tenants.index')
            ->with('success', 'Tenant berhasil dibuat.');
    }

    public function edit(Request $request, Tenant $tenant): View
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        return view('platform.tenants.edit', compact('tenant'));
    }

    public function update(PlatformTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validated();

        $tenant->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug(($data['slug'] ?? '') ?: $data['name'], $tenant),
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'attendance_radius_meters' => $data['attendance_radius_meters'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('platform.tenants.index')
            ->with('success', 'Tenant berhasil diperbarui.');
    }

    public function destroy(Request $request, Tenant $tenant): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        abort_if($tenant->users()->exists(), 422, 'Tenant yang masih memiliki user tidak bisa dihapus.');

        $tenant->delete();

        return redirect()
            ->route('platform.tenants.index')
            ->with('success', 'Tenant berhasil dihapus.');
    }

    private function uniqueSlug(string $value, ?Tenant $ignoreTenant = null): string
    {
        $baseSlug = Str::slug($value);
        $baseSlug = $baseSlug === '' ? 'tenant' : $baseSlug;
        $slug = $baseSlug;
        $counter = 2;

        while (Tenant::query()
            ->where('slug', $slug)
            ->when($ignoreTenant, fn ($query) => $query->whereKeyNot($ignoreTenant->id))
            ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
