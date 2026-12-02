<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Environment;
use App\Models\TestCategory;
use App\Models\TestRecord;
use App\Models\User;
use App\Services\IntervalResolver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VolumeTestSeeder extends Seeder
{
    /**
     * DUMMY DATA for the performance experiment (Chapter 6, Experiment 4).
     * Creates one client with 10 sites, 10,000 appliances and 100,000 test records.
     * Run on its own: php artisan db:seed --class=VolumeTestSeeder
     */
    private const SITES = 10;
    private const APPLIANCES_PER_SITE = 1000;
    private const TESTS_PER_APPLIANCE = 10;

    public function run(IntervalResolver $resolver): void
    {
        $admin        = User::where('role', User::ROLE_ADMINISTRATOR)->firstOrFail();
        $category     = TestCategory::where('name', 'Appliance test')->firstOrFail();
        $environments = Environment::all();

        // Standard rule for each environment, looked up once to keep the seeder fast
        $rules = [];
        foreach ($environments as $environment) {
            $rules[$environment->id] = $resolver->findRule($category->id, $environment->id, null, null);
        }

        // One transaction makes thousands of inserts much faster
        DB::transaction(function () use ($admin, $category, $environments, $rules, $resolver) {
            $client = Client::create(['name' => 'Volume Test Client']);
            $tagNumber = 1;

            for ($s = 1; $s <= self::SITES; $s++) {
                $site = $client->sites()->create(['name' => "Volume Site $s", 'address' => "$s Example Street"]);

                for ($a = 1; $a <= self::APPLIANCES_PER_SITE; $a++) {
                    $environment = $environments->random();
                    $rule = $rules[$environment->id];

                    $appliance = $site->appliances()->create([
                        'environment_id'   => $environment->id,
                        'tag_number'       => sprintf('VOL-%05d', $tagNumber++),
                        'description'      => 'Volume test item',
                        'equipment_type'   => 'Appliance',
                        'insulation_class' => 'Class I',
                    ]);

                    // Latest test is within the last interval, so most items are not yet due;
                    // about 1 in 20 is pushed back further so it is overdue
                    $daysBack = rand(0, $rule->interval_months * 30);
                    if (rand(1, 20) === 1) {
                        $daysBack += $rule->interval_months * 30;
                    }
                    $latest = today()->subDays($daysBack);

                    // Oldest test first, so the latest test gets the highest id
                    $records = [];
                    for ($t = self::TESTS_PER_APPLIANCE - 1; $t >= 0; $t--) {
                        $testedOn = $latest->copy()->subMonths($t * 3);

                        $records[] = [
                            'appliance_id'     => $appliance->id,
                            'test_category_id' => $category->id,
                            'user_id'          => $admin->id,
                            'interval_rule_id' => $rule->id,
                            'tested_on'        => $testedOn->toDateString(),
                            'result'           => 'pass',
                            'next_due_date'    => $resolver->nextDueDate($testedOn, $rule)->toDateString(),
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ];
                    }

                    // Saves all 10 records in one query
                    TestRecord::insert($records);
                }
            }
        });
    }
}