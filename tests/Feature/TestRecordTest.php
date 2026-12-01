<?php

namespace Tests\Feature;

use App\Models\Appliance;
use App\Models\Client;
use App\Models\Environment;
use App\Models\IntervalRule;
use App\Models\TestCategory;
use App\Models\TestRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class TestRecordTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Appliance $appliance;
    private TestCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin    = User::factory()->create(['role' => User::ROLE_ADMINISTRATOR]);
        $this->category = TestCategory::create(['name' => 'Appliance test']);
        $environment    = Environment::create(['name' => 'Factory or workshop']);
        $client         = Client::create(['name' => 'Test Client']);
        $site           = $client->sites()->create(['name' => 'Site A', 'address' => '1 Example Street']);

        // Standard rule: 12 months
        IntervalRule::create([
            'test_category_id' => $this->category->id,
            'environment_id'   => $environment->id,
            'interval_months'  => 12,
        ]);

        $this->appliance = $site->appliances()->create([
            'environment_id'   => $environment->id,
            'tag_number'       => 'TEST-0001',
            'description'      => 'Kettle',
            'equipment_type'   => 'Appliance',
            'insulation_class' => 'Class I',
        ]);
    }

    /**
     * Record a test for the appliance as the Administrator.
     */
    private function recordTest(string $result, string $date = '2026-03-15'): void
    {
        $this->actingAs($this->admin)->post("/admin/appliances/{$this->appliance->id}/tests", [
            'test_category_id' => $this->category->id,
            'tested_on'        => $date,
            'result'           => $result,
        ]);
    }

    public function test_recording_a_test_stores_the_calculated_due_date(): void
    {
        $this->recordTest('pass');

        $this->assertEquals('2027-03-15', TestRecord::first()->next_due_date->toDateString());
    }

    public function test_failed_test_marks_appliance_out_of_service(): void
    {
        $this->recordTest('fail');

        $this->assertEquals('out_of_service', $this->appliance->fresh()->service_status);
    }

    public function test_pass_after_failure_returns_appliance_to_service(): void
    {
        $this->recordTest('fail', '2026-03-15');
        $this->recordTest('pass', '2026-03-20');

        $this->assertEquals('in_service', $this->appliance->fresh()->service_status);
    }

    public function test_test_record_cannot_be_changed(): void
    {
        $this->recordTest('pass');

        $this->expectException(LogicException::class);

        TestRecord::first()->update(['result' => 'fail']);
    }

    public function test_test_record_cannot_be_deleted(): void
    {
        $this->recordTest('pass');

        $this->expectException(LogicException::class);

        TestRecord::first()->delete();
    }
}