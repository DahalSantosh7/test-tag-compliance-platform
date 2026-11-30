<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Show the form for adding a site to a client.
     */
    public function create(Client $client)
    {
        return view('admin.sites.create', [
            'client' => $client,
            'site'   => new Site(),
        ]);
    }

    /**
     * Save a new site for a client.
     */
    public function store(Request $request, Client $client)
    {
        // The client comes from the URL, not the form, so the site is always linked to the right client
        $client->sites()->create($this->validateSite($request));

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Site added.');
    }

    /**
     * Show the form for editing a site.
     */
    public function edit(Site $site)
    {
        return view('admin.sites.edit', compact('site'));
    }

    /**
     * Save changes to a site.
     */
    public function update(Request $request, Site $site)
    {
        $site->update($this->validateSite($request));

        return redirect()->route('admin.clients.show', $site->client_id)
            ->with('success', 'Site updated.');
    }

    /**
     * Validation rules used by both store and update.
     */
    private function validateSite(Request $request): array
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        // An unticked checkbox sends nothing, so a missing value means inactive
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}