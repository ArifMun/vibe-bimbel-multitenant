<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_can_be_rendered(): void
    {
        $user = User::factory()->create([
            'tenant_id' => Tenant::factory(),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Profile Saya');
    }

    public function test_user_can_update_profile_and_upload_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'tenant_id' => Tenant::factory(),
        ]);

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Arif Muntaha',
                'email' => 'arif@example.com',
                'bio' => 'Admin bimbel.',
                'photo' => UploadedFile::fake()->image('profile.jpg'),
            ])
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Arif Muntaha', $user->name);
        $this->assertSame('arif@example.com', $user->email);
        $this->assertSame('Admin bimbel.', $user->bio);
        $this->assertNotNull($user->photo_path);
        Storage::disk('public')->assertExists($user->photo_path);
    }

    public function test_user_can_delete_profile_photo(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('profile.jpg')->store('profile-photos', 'public');
        $user = User::factory()->create([
            'tenant_id' => Tenant::factory(),
            'photo_path' => $path,
        ]);

        $this->actingAs($user)
            ->delete('/profile/photo')
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNull($user->photo_path);
        Storage::disk('public')->assertMissing($path);
    }
}
