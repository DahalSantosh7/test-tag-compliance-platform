<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ServiceJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnicianJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_technician_sees_only_their_own_jobs(): void
    {
        $technician = User::factory()->create(['role' => User::ROLE_TECHNICIAN]);
        $otherTech  = User::factory()->create(['role' => User::ROLE_TECHNICIAN]);

        $client = Client::create(['name' => 'Test Client']);
        $mySite    = $client->sites()->create(['name' => 'My Site', 'address' => '1 Example Street']);
        $otherSite = $client->sites()->create(['name' => 'Other Site', 'address' => '2 Example Street']);

        ServiceJob::create(['site_id' => $mySite->id, 'technician_id' => $technician->id, 'scheduled_for' => now()->addDay()]);
        ServiceJob::create(['site_id' => $otherSite->id, 'technician_id' => $otherTech->id, 'scheduled_for' => now()->addDay()]);

        $this->actingAs($technician)
            ->get('/technician/jobs')
            ->assertSee('My Site')
            ->assertDontSee('Other Site');
    }

    public function test_job_cannot_be_assigned_to_a_non_technician(): void
    {
        $admin  = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $site   = Client::create(['name' => 'Test Client'])
            ->sites()->create(['name' => 'Site A', 'address' => '1 Example Street']);

        $this->actingAs($admin)->post('/admin/jobs', [
            'site_id'       => $site->id,
            'technician_id' => $client->id,
            'scheduled_for' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors('technician_id');

        $this->assertEquals(0, ServiceJob::count());
    }
}