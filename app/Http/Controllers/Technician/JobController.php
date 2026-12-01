<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\ServiceJob;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * List the logged-in Technician's upcoming jobs (US-10).
     */
    public function index(Request $request)
    {
        // Only jobs assigned to this Technician (FR-04)
        $jobs = ServiceJob::with('site.client')
            ->where('technician_id', $request->user()->id)
            ->whereDate('scheduled_for', '>=', today())
            ->orderBy('scheduled_for')
            ->get();

        return view('technician.jobs', compact('jobs'));
    }
}