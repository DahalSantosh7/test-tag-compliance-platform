<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Environment;
use App\Models\IntervalRule;
use App\Models\TestCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Fix "today" so the results do not depend on when the tests run
        Carbon::setTestNow('2026-12-01');

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $category    = TestCategory::create(['name' => 'Appliance test']);
        $environment = Environment::create(['name' => 'Construction site']);
        $site        = Client::create(['name' => 'Test Client'])
            ->sites()->create(['name' => 'Site A', 'address' => '1 Example Street']);

        // 3-month rule
        IntervalRule::create([
            'test_category_id' => $category->id,
            'environment_id'   => $environment->id,
            'interval_months'  => 3,
        ]);

        foreach (['OLD-0001' => '2026-07-01', 'SOON-0001' => '2026-09-15', 'LATER-0001' => '2026-11-20'] as $tag => $date) {
            $appliance = $site->appliances()->create([
                'environment_id'   => $environment->id,
                'tag_number'       => $tag,
                'description'      => 'Drill',
                'equipment_type'   => 'Appliance',
                'insulation_class' => 'Class II',
            ]);

            $this->actingAs($this->admin)->post("/admin/appliances/{$appliance->id}/tests", [
                'test_category_id' => $category->id,
                'tested_on'        => $date,
                'result'           => 'pass',
            ]);
        }
    }

    public function test_overdue_item_is_listed(): void
    {
        // Tested 1 July + 3 months = due 1 October, which is before 1 December
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertOk();
        $this->assertEquals(['OLD-0001'], $response->viewData('overdue')->pluck('appliance.tag_number')->values()->all());
    }

    public function test_only_items_due_within_30_days_are_due_soon(): void
    {
        // SOON: due 15 December (within 30 days). LATER: due 20 February (not within 30 days).
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $this->assertEquals(['SOON-0001'], $response->viewData('dueSoon')->pluck('appliance.tag_number')->values()->all());
    }
}