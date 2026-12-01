<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appliance;
use App\Models\TestCategory;
use App\Services\IntervalResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TestRecordController extends Controller
{
    /**
     * Show an appliance and its full test history.
     */
    public function index(Appliance $appliance)
    {
        $records = $appliance->testRecords()
            ->with(['testCategory', 'user'])
            ->orderByDesc('tested_on')
            ->orderByDesc('id')
            ->get();

        return view('admin.tests.index', compact('appliance', 'records'));
    }

    /**
     * Show the form for recording a test.
     */
    public function create(Appliance $appliance)
    {
        $categories = TestCategory::orderBy('name')->get();

        return view('admin.tests.create', compact('appliance', 'categories'));
    }

    /**
     * Save a test result and calculate the next due date.
     */
    public function store(Request $request, Appliance $appliance, IntervalResolver $resolver)
    {
        $data = $request->validate([
            'test_category_id'            => ['required', 'exists:test_categories,id'],
            'tested_on'                   => ['required', 'date', 'before_or_equal:today'],
            'result'                      => ['required', Rule::in(['pass', 'fail'])],
            'earth_continuity_ohms'       => ['nullable', 'numeric', 'min:0'],
            'insulation_resistance_mohms' => ['nullable', 'numeric', 'min:0'],
            'rcd_trip_time_ms'            => ['nullable', 'integer', 'min:0'],
            'notes'                       => ['nullable', 'string', 'max:1000'],
        ]);

        // Find the rule for this appliance: site override, then client override, then standard
        $rule = $resolver->findRule(
            (int) $data['test_category_id'],
            $appliance->environment_id,
            $appliance->site->client_id,
            $appliance->site_id
        );

        if (! $rule) {
            return back()
                ->withErrors(['test_category_id' => 'No interval rule exists for this test and environment.'])
                ->withInput();
        }

        $data['user_id']          = $request->user()->id;
        $data['interval_rule_id'] = $rule->id;
        $data['next_due_date']    = $resolver->nextDueDate(Carbon::parse($data['tested_on']), $rule);

        // Save the record and update the appliance together, so one cannot happen without the other
        DB::transaction(function () use ($appliance, $data) {
            $appliance->testRecords()->create($data);

            // A failed test takes the item out of service; a later pass puts it back (FR-28, FR-29)
            $appliance->update([
                'service_status' => $data['result'] === 'fail' ? 'out_of_service' : 'in_service',
            ]);
        });

        return redirect()->route('admin.tests.index', $appliance)
            ->with('success', 'Test recorded.');
    }
}