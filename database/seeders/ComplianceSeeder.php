<?php

namespace Database\Seeders;

use App\Models\Environment;
use App\Models\IntervalRule;
use App\Models\TestCategory;
use Illuminate\Database\Seeder;

class ComplianceSeeder extends Seeder
{
    /**
     * Sample environments, test categories and standard retest intervals.
     *
     * DUMMY DATA: used during development only. Real client data is not used for
     * privacy reasons, and these sample intervals will be replaced with the
     * intervals confirmed in writing by Wellington Test & Tag.
     */
    public function run(): void
    {
        // Environment name => sample appliance test interval in months
        $environments = [
            'Construction site'         => 3,
            'Factory or workshop'       => 6,
            'Hire equipment'            => 3,
            'Commercial cleaning'       => 6,
            'Hospital or care facility' => 6,
            'Residential accommodation' => 24,
            'Office or school'          => 60,
        ];

        $applianceTest = TestCategory::firstOrCreate(['name' => 'Appliance test']);
        $rcdPushButton = TestCategory::firstOrCreate(['name' => 'RCD push-button test']);
        $rcdTripTime   = TestCategory::firstOrCreate(['name' => 'RCD trip-time test']);

        foreach ($environments as $name => $months) {
            $environment = Environment::firstOrCreate(['name' => $name]);

            $this->standardRule($applianceTest, $environment, $months);
            $this->standardRule($rcdPushButton, $environment, 3);
            $this->standardRule($rcdTripTime, $environment, 12);
        }
    }

    /**
     * Create or update a standard rule (no client or site, so it applies when no override exists).
     */
    private function standardRule(TestCategory $category, Environment $environment, int $months): void
    {
        IntervalRule::updateOrCreate(
            [
                'test_category_id' => $category->id,
                'environment_id'   => $environment->id,
                'client_id'        => null,
                'site_id'          => null,
            ],
            ['interval_months' => $months]
        );
    }
}