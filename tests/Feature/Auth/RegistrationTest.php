<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun awal');
    }

    public function test_new_user_can_register(): void
    {
        $this->post('/register', [
            'tenant_name' => 'Bimbel Cerdas',
            'name' => 'Admin Bimbel',
            'email' => 'admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('tenants', [
            'name' => 'Bimbel Cerdas',
            'slug' => 'bimbel-cerdas',
            'is_active' => true,
        ]);

        $user = auth()->user();

        $this->assertTrue($user->hasRole('admin-bimbel'));
        $this->assertTrue($user->hasPermission('users.manage'));
    }
}
