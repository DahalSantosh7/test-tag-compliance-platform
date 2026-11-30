<?php

namespace App\Services;

use App\Models\IntervalRule;
use Illuminate\Support\Carbon;

class IntervalResolver
{
    /**
     * Find the rule that applies, using the most specific match:
     * site override first, then client override, then the standard rule.
     */
    public function findRule(int $testCategoryId, int $environmentId, ?int $clientId, ?int $siteId): ?IntervalRule
    {
        // 1. Rule agreed for this specific site
        if ($siteId !== null) {
            $rule = IntervalRule::where('test_category_id', $testCategoryId)
                ->where('environment_id', $environmentId)
                ->where('site_id', $siteId)
                ->first();

            if ($rule) {
                return $rule;
            }
        }

        // 2. Rule agreed for the client, covering all of its sites
        if ($clientId !== null) {
            $rule = IntervalRule::where('test_category_id', $testCategoryId)
                ->where('environment_id', $environmentId)
                ->where('client_id', $clientId)
                ->whereNull('site_id')
                ->first();

            if ($rule) {
                return $rule;
            }
        }

        // 3. Standard rule (no client or site)
        return IntervalRule::where('test_category_id', $testCategoryId)
            ->where('environment_id', $environmentId)
            ->whereNull('client_id')
            ->whereNull('site_id')
            ->first();
    }

    /**
     * Calculate the next due date from the test date and the rule's interval.
     */
    public function nextDueDate(Carbon $testDate, IntervalRule $rule): Carbon
    {
        // NoOverflow keeps end-of-month dates in the right month (31 Jan + 1 month = 28 Feb, not 3 Mar)
        return $testDate->copy()->addMonthsNoOverflow($rule->interval_months);
    }
}