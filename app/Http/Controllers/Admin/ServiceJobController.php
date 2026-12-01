<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceJob;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceJobController extends Controller
{
    /**
     * List upcoming jobs.
     */
    public function index()
    {
        $jobs = ServiceJob::with(['site.client', 'technician'])
            ->whereDate('scheduled_for', '>=', today())
            ->orderBy('scheduled_for')
            ->get();

        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for booking a job.
     */
    public function create()
    {
        $sites = Site::with('client')->where('is_active', true)->orderBy('name')->get();

        $technicians = User::where('role', User::ROLE_TECHNICIAN)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.jobs.create', compact('sites', 'technicians'));
    }

    /**
     * Save a new job (US-07).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'site_id'       => ['required', 'exists:sites,id'],
            // Only active Technicians can be assigned
            'technician_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', User::ROLE_TECHNICIAN)
                    ->where('is_active', true),
            ],
            'scheduled_for' => ['required', 'date', 'after_or_equal:today'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ]);

        ServiceJob::create($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job booked.');
    }
}