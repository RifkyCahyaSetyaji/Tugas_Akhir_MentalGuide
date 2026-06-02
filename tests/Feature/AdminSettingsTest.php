<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    // ─── helpers ────────────────────────────────────────────────────────────

    /** Create and return an admin user, already authenticated. */
    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'role'      => 'admin',
            'is_active' => true,
        ]);
        $this->actingAs($admin);
        return $admin;
    }

    /** Create and return a regular user. */
    private function regularUser(): User
    {
        return User::factory()->create([
            'role'      => 'user',
            'is_active' => true,
        ]);
    }

    // ─── access control tests ────────────────────────────────────────────────

    /** Unauthenticated visitors are redirected away from settings. */
    public function test_guest_cannot_access_settings(): void
    {
        $response = $this->get(route('admin.settings'));
        $response->assertRedirect(); // 302 redirect to login
    }

    /** Non-admin authenticated users cannot access settings. */
    public function test_non_admin_cannot_access_settings(): void
    {
        $this->actingAs($this->regularUser());
        $response = $this->get(route('admin.settings'));
        // Should either redirect or return 403 – not 200
        $this->assertNotEquals(200, $response->status());
    }

    /** Admin can see the settings page. */
    public function test_admin_can_access_settings(): void
    {
        $this->actingAsAdmin();
        $response = $this->get(route('admin.settings'));
        $response->assertStatus(200);
    }

    // ─── profile update tests ─────────────────────────────────────────────────

    /** Admin can update their name and email successfully. */
    public function test_admin_can_update_profile(): void
    {
        $admin = $this->actingAsAdmin();

        $response = $this->put(route('admin.settings.profile'), [
            'name'  => 'Admin Baru',
            'email' => 'adminbaru@mentalguide.id',
        ]);

        $response->assertRedirect(route('admin.settings'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id'    => $admin->id,
            'name'  => 'Admin Baru',
            'email' => 'adminbaru@mentalguide.id',
        ]);
    }

    /** Profile update fails when name is missing. */
    public function test_profile_update_requires_name(): void
    {
        $this->actingAsAdmin();

        $response = $this->put(route('admin.settings.profile'), [
            'name'  => '',
            'email' => 'admin@mentalguide.id',
        ]);

        $response->assertSessionHasErrors('name');
    }

    /** Profile update fails when email is invalid. */
    public function test_profile_update_requires_valid_email(): void
    {
        $this->actingAsAdmin();

        $response = $this->put(route('admin.settings.profile'), [
            'name'  => 'Admin',
            'email' => 'bukan-email-valid',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** Profile update fails when email is already taken by another user. */
    public function test_profile_update_rejects_duplicate_email(): void
    {
        $this->actingAsAdmin();

        $other = $this->regularUser();

        $response = $this->put(route('admin.settings.profile'), [
            'name'  => 'Admin',
            'email' => $other->email,
        ]);

        $response->assertSessionHasErrors('email');
    }

    // ─── password change tests ────────────────────────────────────────────────

    /** Admin can change password with correct current password. */
    public function test_admin_can_change_password(): void
    {
        $admin = User::factory()->create([
            'role'      => 'admin',
            'is_active' => true,
            'password'  => bcrypt('password123'),
        ]);
        $this->actingAs($admin);

        $response = $this->put(route('admin.settings.password'), [
            'current_password'      => 'password123',
            'password'              => 'NewSecure@456',
            'password_confirmation' => 'NewSecure@456',
        ]);

        $response->assertRedirect(route('admin.settings'));
        $response->assertSessionHas('success');
    }

    /** Password change fails when current password is wrong. */
    public function test_password_change_fails_with_wrong_current_password(): void
    {
        $admin = User::factory()->create([
            'role'      => 'admin',
            'is_active' => true,
            'password'  => bcrypt('password123'),
        ]);
        $this->actingAs($admin);

        $response = $this->put(route('admin.settings.password'), [
            'current_password'      => 'salahPassword!',
            'password'              => 'NewSecure@456',
            'password_confirmation' => 'NewSecure@456',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    /** Password change fails when new password confirmation does not match. */
    public function test_password_change_fails_when_confirmation_mismatch(): void
    {
        $admin = User::factory()->create([
            'role'      => 'admin',
            'is_active' => true,
            'password'  => bcrypt('password123'),
        ]);
        $this->actingAs($admin);

        $response = $this->put(route('admin.settings.password'), [
            'current_password'      => 'password123',
            'password'              => 'NewSecure@456',
            'password_confirmation' => 'TidakSama@999',
        ]);

        $response->assertSessionHasErrors('password');
    }
}
