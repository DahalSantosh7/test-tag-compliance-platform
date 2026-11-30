<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientSiteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a test Administrator.
     */
    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
    }

    public function test_administrator_can_create_a_client(): void
    {
        $this->actingAs($this->admin())->post('/admin/clients', [
            'name'      => 'Test School',
            'is_active' => '1',
        ]);

        $this->assertDatabaseHas('clients', ['name' => 'Test School', 'is_active' => true]);
    }

    // M4 acceptance check: a client with two sites can be created
    public function test_administrator_can_add_two_sites_to_a_client(): void
    {
        $admin = $this->admin();
        $client = Client::create(['name' => 'Test School']);

        $this->actingAs($admin)->post("/admin/clients/{$client->id}/sites", [
            'name'      => 'Main Campus',
            'address'   => '1 Example Street',
            'is_active' => '1',
        ]);

        $this->actingAs($admin)->post("/admin/clients/{$client->id}/sites", [
            'name'      => 'Sports Centre',
            'address'   => '2 Example Street',
            'is_active' => '1',
        ]);

        $this->assertCount(2, $client->sites()->get());
    }

    public function test_technician_cannot_add_a_site(): void
    {
        $technician = User::factory()->create(['role' => User::ROLE_TECHNICIAN]);
        $client = Client::create(['name' => 'Test School']);

        $this->actingAs($technician)
            ->post("/admin/clients/{$client->id}/sites", [
                'name'    => 'Main Campus',
                'address' => '1 Example Street',
            ])
            ->assertForbidden();

        $this->assertCount(0, $client->sites()->get());
    }
}