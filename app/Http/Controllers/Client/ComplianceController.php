<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TestRecord;
use Illuminate\Http\Request;

class ComplianceController extends Controller
{
    /**
     * Show the compliance status of the client's own equipment.
     */
    public function index(Request $request)
    {
        $client = $request->user()->client;

        // A client user not yet linked to an organisation sees an empty page instead of an error
        if (! $client) {
            return view('client.compliance', ['client' => null, 'records' => collect()]);
        }

        // Latest record for each appliance and test type
        $latestIds = TestRecord::selectRaw('MAX(id)')->groupBy('appliance_id', 'test_category_id');

        // Only records from this client's own sites (FR-03)
        $records = TestRecord::whereIn('id', $latestIds)
            ->whereHas('appliance.site', fn ($query) => $query->where('client_id', $client->id))
            ->with(['appliance.site', 'testCategory'])
            ->orderBy('next_due_date')
            ->get();

        return view('client.compliance', compact('client', 'records'));
    }
}