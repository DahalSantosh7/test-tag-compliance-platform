@extends('layouts.app')

@section('title', 'Clients')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Clients</h1>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">Add client</a>
    </div>

    @if ($clients->isEmpty())
        <p>No clients yet.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Billing email</th>
                    <th>Sites</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clients as $client)
                    <tr>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->billing_email }}</td>
                        <td>{{ $client->sites_count }}</td>
                        <td>{{ $client->is_active ? 'Active' : 'Inactive' }}</td>
                        <td><a href="{{ route('admin.clients.show', $client) }}">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection