<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * List all clients with their number of sites.
     */
    public function index()
    {
        $clients = Client::withCount('sites')->orderBy('name')->get();

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Show the form for adding a client.
     */
    public function create()
    {
        return view('admin.clients.create', ['client' => new Client()]);
    }

    /**
     * Save a new client.
     */
    public function store(Request $request)
    {
        $client = Client::create($this->validateClient($request));

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Client created.');
    }

    /**
     * Show one client and its sites.
     */
    public function show(Client $client)
    {
        $client->load('sites');

        return view('admin.clients.show', compact('client'));
    }

    /**
     * Show the form for editing a client.
     */
    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Save changes to a client.
     */
    public function update(Request $request, Client $client)
    {
        $client->update($this->validateClient($request));

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Client updated.');
    }

    /**
     * Validation rules used by both store and update.
     */
    private function validateClient(Request $request): array
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'billing_email'   => ['nullable', 'email', 'max:255'],
            'billing_address' => ['nullable', 'string', 'max:255'],
        ]);

        // An unticked checkbox sends nothing, so a missing value means inactive
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}