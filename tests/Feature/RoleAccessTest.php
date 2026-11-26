<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a test user with the given role.
     */
    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    // Guests are sent to the login page

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_technician_jobs(): void
    {
        $this->get('/technician/jobs')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_client_compliance(): void
    {
        $this->get('/client/compliance')->assertRedirect('/login');
    }

    // Administrator pages

    public function test_administrator_can_open_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_ADMINISTRATOR))
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_technician_cannot_open_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_TECHNICIAN))
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_client_cannot_open_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_CLIENT))
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    // Technician pages

    public function test_technician_can_open_technician_jobs(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_TECHNICIAN))
            ->get('/technician/jobs')
            ->assertOk();
    }

    public function test_administrator_cannot_open_technician_jobs(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_ADMINISTRATOR))
            ->get('/technician/jobs')
            ->assertForbidden();
    }

    public function test_client_cannot_open_technician_jobs(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_CLIENT))
            ->get('/technician/jobs')
            ->assertForbidden();
    }

    // Client pages

    public function test_client_can_open_client_compliance(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_CLIENT))
            ->get('/client/compliance')
            ->assertOk();
    }

    public function test_administrator_cannot_open_client_compliance(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_ADMINISTRATOR))
            ->get('/client/compliance')
            ->assertForbidden();
    }

    public function test_technician_cannot_open_client_compliance(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_TECHNICIAN))
            ->get('/client/compliance')
            ->assertForbidden();
    }

    // Each role is sent to its own start page

    public function test_administrator_is_sent_to_admin_dashboard(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_ADMINISTRATOR))
            ->get('/dashboard')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_technician_is_sent_to_technician_jobs(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_TECHNICIAN))
            ->get('/dashboard')
            ->assertRedirect('/technician/jobs');
    }

    public function test_client_is_sent_to_client_compliance(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_CLIENT))
            ->get('/dashboard')
            ->assertRedirect('/client/compliance');
    }
}