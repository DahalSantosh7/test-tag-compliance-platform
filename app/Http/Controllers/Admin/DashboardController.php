<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appliance;
use App\Models\TestRecord;

class DashboardController extends Controller
{
    /**
     * Show overdue items, items due soon and failed items.
     */
    public function index()
    {
        // Latest record for each appliance and test type; a correction is always the newest record
        $latestIds = TestRecord::selectRaw('MAX(id)')->groupBy('appliance_id', 'test_category_id');

        $latest = TestRecord::whereIn('id', $latestIds)
            ->with(['appliance.site.client', 'testCategory'])
            ->orderBy('next_due_date')
            ->get();

        $today = today();

        $overdue = $latest->filter(fn ($record) => $record->next_due_date->lt($today));

        $dueSoon = $latest->filter(fn ($record) => $record->next_due_date->between($today, $today->copy()->addDays(30)));

        // Failed items waiting for repair or retest (US-03)
        $failed = Appliance::where('service_status', 'out_of_service')
            ->with('site.client')
            ->get();

        return view('admin.dashboard', compact('overdue', 'dueSoon', 'failed'));
    }
}