<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login_from_admin_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/departments')->assertRedirect(route('admin.login'));
        $this->get('/test')->assertRedirect(route('admin.login'));
    }

    public function test_guests_cannot_create_departments(): void
    {
        $this->post('/admin/departments', [
            'name' => 'Cardiology',
            'slug' => 'cardiology',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('departments', 0);
    }

    public function test_non_admin_users_are_forbidden_from_admin_pages(): void
    {
        $user = User::factory()->create(); // default role: user

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/departments')->assertForbidden();
        $this->actingAs($user)->get('/test')->assertForbidden();
    }

    public function test_admin_can_log_in_and_reach_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'a-very-secret-password',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'a-very-secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'a-very-secret-password',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_non_admin_accounts(): void
    {
        User::factory()->create([
            'email' => 'patient@example.com',
            'password' => 'a-very-secret-password',
        ]);

        $this->post('/admin/login', [
            'email' => 'patient@example.com',
            'password' => 'a-very-secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
