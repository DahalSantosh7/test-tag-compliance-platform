<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appliance;
use App\Models\Environment;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplianceController extends Controller
{
    /**
     * List the appliances at a site.
     */
    public function index(Site $site)
    {
        $appliances = $site->appliances()->with('environment')->orderBy('tag_number')->get();

        return view('admin.appliances.index', compact('site', 'appliances'));
    }

    /**
     * Show the form for adding an appliance to a site.
     */
    public function create(Site $site)
    {
        $environments = Environment::orderBy('name')->get();

        return view('admin.appliances.create', compact('site', 'environments'));
    }

    /**
     * Save a new appliance for a site.
     */
    public function store(Request $request, Site $site)
    {
        $data = $request->validate([
            'tag_number'       => ['required', 'string', 'max:50', 'unique:appliances,tag_number'],
            'description'      => ['required', 'string', 'max:255'],
            'location'         => ['nullable', 'string', 'max:255'],
            'equipment_type'   => ['required', Rule::in(Appliance::EQUIPMENT_TYPES)],
            'insulation_class' => ['required', Rule::in(Appliance::INSULATION_CLASSES)],
            'environment_id'   => ['required', 'exists:environments,id'],
        ]);

        // New items start in service; the site comes from the URL
        $site->appliances()->create($data);

        return redirect()->route('admin.appliances.index', $site)
            ->with('success', 'Appliance added.');
    }
}