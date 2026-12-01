<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Environment;
use App\Models\IntervalRule;
use App\Models\TestCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientComplianceTest extends TestCase
{
    use RefreshDatabase;

    private User $clientUser;

    protected function setUp(): void
    {
        parent::setUp();

        $admin       = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $category    = TestCategory::create(['name' => 'Appliance test']);
        $environment = Environment::create(['name' => 'Office or school']);

        IntervalRule::create([
            'test_category_id' => $category->id,
            'environment_id'   => $environment->id,
            'interval_months'  => 12,
        ]);

        // Two clients, each with one tested appliance
        foreach (['Own Client' => 'OWN-0001', 'Other Client' => 'OTHER-0001'] as $name => $tag) {
            $client = Client::create(['name' => $name]);
            $site   = $client->sites()->create(['name' => $name . ' Site', 'address' => '1 Example Street']);

            $appliance = $site->appliances()->create([
                'environment_id'   => $environment->id,
                'tag_number'       => $tag,
                'description'      => 'Monitor',
                'equipment_type'   => 'Appliance',
                'insulation_class' => 'Class II',
            ]);

            $this->actingAs($admin)->post("/admin/appliances/{$appliance->id}/tests", [
                'test_category_id' => $category->id,
                'tested_on'        => '2026-11-01',
                'result'           => 'pass',
            ]);
        }

        $this->clientUser = User::factory()->create([
            'role'      => User::ROLE_CLIENT,
            'client_id' => Client::where('name', 'Own Client')->first()->id,
        ]);
    }

    public function test_client_sees_own_equipment(): void
    {
        $this->actingAs($this->clientUser)
            ->get('/client/compliance')
            ->assertOk()
            ->assertSee('OWN-0001');
    }

    public function test_client_cannot_see_another_clients_equipment(): void
    {
        $this->actingAs($this->clientUser)
            ->get('/client/compliance')
            ->assertDontSee('OTHER-0001');
    }
}