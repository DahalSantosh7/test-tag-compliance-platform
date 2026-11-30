<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Environment;
use App\Models\IntervalRule;
use App\Models\Site;
use App\Models\TestCategory;
use App\Services\IntervalResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class IntervalResolverTest extends TestCase
{
    use RefreshDatabase;

    private IntervalResolver $resolver;
    private TestCategory $category;
    private Environment $environment;
    private Client $client;
    private Site $site;
    private Site $otherSite;

    protected function setUp(): void
    {
        parent::setUp();

        $this->resolver    = new IntervalResolver();
        $this->category    = TestCategory::create(['name' => 'Appliance test']);
        $this->environment = Environment::create(['name' => 'Factory or workshop']);
        $this->client      = Client::create(['name' => 'Test Client']);
        $this->site        = $this->client->sites()->create(['name' => 'Site A', 'address' => '1 Example Street']);
        $this->otherSite   = $this->client->sites()->create(['name' => 'Site B', 'address' => '2 Example Street']);

        // Standard rule used in every test: 12 months
        $this->addRule(12);
    }

    /**
     * Add a rule, optionally as a client or site override.
     */
    private function addRule(int $months, ?int $clientId = null, ?int $siteId = null): void
    {
        IntervalRule::create([
            'test_category_id' => $this->category->id,
            'environment_id'   => $this->environment->id,
            'client_id'        => $clientId,
            'site_id'          => $siteId,
            'interval_months'  => $months,
        ]);
    }

    /**
     * Find the rule for a site, using that site's client.
     */
    private function findFor(Site $site): ?IntervalRule
    {
        return $this->resolver->findRule($this->category->id, $this->environment->id, $site->client_id, $site->id);
    }

    public function test_standard_rule_is_used_when_there_is_no_override(): void
    {
        $this->assertEquals(12, $this->findFor($this->site)->interval_months);
    }

    public function test_client_override_is_used_instead_of_standard_rule(): void
    {
        $this->addRule(6, clientId: $this->client->id);

        $this->assertEquals(6, $this->findFor($this->site)->interval_months);
    }

    public function test_site_override_is_used_instead_of_client_override(): void
    {
        $this->addRule(6, clientId: $this->client->id);
        $this->addRule(3, siteId: $this->site->id);

        $this->assertEquals(3, $this->findFor($this->site)->interval_months);
    }

    public function test_client_override_applies_to_all_sites_of_that_client(): void
    {
        $this->addRule(6, clientId: $this->client->id);

        $this->assertEquals(6, $this->findFor($this->otherSite)->interval_months);
    }

    public function test_site_override_does_not_affect_other_sites(): void
    {
        $this->addRule(3, siteId: $this->site->id);

        $this->assertEquals(12, $this->findFor($this->otherSite)->interval_months);
    }

    public function test_another_clients_override_is_not_used(): void
    {
        $otherClient = Client::create(['name' => 'Other Client']);
        $this->addRule(6, clientId: $otherClient->id);

        $this->assertEquals(12, $this->findFor($this->site)->interval_months);
    }

    public function test_no_rule_is_returned_when_none_exists(): void
    {
        $otherCategory = TestCategory::create(['name' => 'RCD trip-time test']);

        $rule = $this->resolver->findRule($otherCategory->id, $this->environment->id, $this->client->id, $this->site->id);

        $this->assertNull($rule);
    }

    public function test_due_date_adds_the_interval_in_months(): void
    {
        $rule = $this->findFor($this->site);

        $due = $this->resolver->nextDueDate(Carbon::parse('2026-03-15'), $rule);

        $this->assertEquals('2027-03-15', $due->toDateString());
    }

    public function test_due_date_stays_in_month_at_end_of_month(): void
    {
        $this->addRule(1, siteId: $this->site->id);
        $rule = $this->findFor($this->site);

        $due = $this->resolver->nextDueDate(Carbon::parse('2026-01-31'), $rule);

        $this->assertEquals('2026-02-28', $due->toDateString());
    }

    public function test_test_date_is_not_changed_by_calculation(): void
    {
        $testDate = Carbon::parse('2026-03-15');

        $this->resolver->nextDueDate($testDate, $this->findFor($this->site));

        $this->assertEquals('2026-03-15', $testDate->toDateString());
    }
}