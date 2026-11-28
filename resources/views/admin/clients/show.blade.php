@extends('layouts.app')

@section('title', $client->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $client->name }}</h1>
        <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-outline-primary">Edit client</a>
    </div>

    <div class="bg-white p-3 border rounded mb-4">
        <p class="mb-1"><strong>Billing email:</strong> {{ $client->billing_email ?? '—' }}</p>
        <p class="mb-1"><strong>Billing address:</strong> {{ $client->billing_address ?? '—' }}</p>
        <p class="mb-0"><strong>Status:</strong> {{ $client->is_active ? 'Active' : 'Inactive' }}</p>
    </div>

    <h2 class="h5">Sites</h2>

    @if ($client->sites->isEmpty())
        <p>No sites yet.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($client->sites as $site)
                    <tr>
                        <td>{{ $site->name }}</td>
                        <td>{{ $site->address }}</td>
                        <td>{{ $site->is_active ? 'Active' : 'Inactive' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.clients.index') }}">&larr; Back to clients</a>
@endsection