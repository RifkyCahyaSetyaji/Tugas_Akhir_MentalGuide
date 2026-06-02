<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user to perform actions
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@mentalguide.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_unauthenticated_cannot_access_index(): void
    {
        $response = $this->get(route('admin.users.index'));
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee($this->admin->email);
    }

    public function test_admin_can_create_user(): void
    {
        $userData = [
            'name' => 'New User Test',
            'email' => 'newuser@mentalguide.com',
            'password' => 'secret123',
            'role' => 'user',
            'phone_number' => '08123456789',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), $userData);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'New User Test',
            'email' => 'newuser@mentalguide.com',
            'role' => 'user',
            'phone_number' => '08123456789',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_user(): void
    {
        $user = User::create([
            'name' => 'Old Name',
            'email' => 'oldemail@mentalguide.com',
            'password' => Hash::make('password123'),
            'role' => 'doctor',
            'is_active' => true,
        ]);

        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updatedemail@mentalguide.com',
            'role' => 'doctor',
            'phone_number' => '08987654321',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), $updateData);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updatedemail@mentalguide.com',
            'phone_number' => '08987654321',
            'is_active' => true,
        ]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));
        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $user = User::create([
            'name' => 'Delete Me',
            'email' => 'deleteme@mentalguide.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $user));
        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_can_toggle_other_user_status(): void
    {
        $user = User::create([
            'name' => 'Toggle Status User',
            'email' => 'toggle@mentalguide.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.users.toggle', $user));
        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(false, $user->fresh()->is_active);
    }
}
