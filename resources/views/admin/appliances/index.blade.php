@extends('layouts.app')

@section('title', 'Appliances')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Appliances at {{ $site->name }}</h1>
        <a href="{{ route('admin.appliances.create', $site) }}" class="btn btn-primary">Add appliance</a>
    </div>

    @if ($appliances->isEmpty())
        <p>No appliances yet.</p>
    @else
                <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Tag</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Class</th>
                    <th>Environment</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appliances as $appliance)
                    <tr>
                        <td>{{ $appliance->tag_number }}</td>
                        <td>{{ $appliance->description }}</td>
                        <td>{{ $appliance->location }}</td>
                        <td>{{ $appliance->equipment_type }}</td>
                        <td>{{ $appliance->insulation_class }}</td>
                        <td>{{ $appliance->environment->name }}</td>
                        <td>{{ str_replace('_', ' ', $appliance->service_status) }}</td>
                        <td><a href="{{ route('admin.tests.index', $appliance) }}">Tests</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.clients.show', $site->client_id) }}">&larr; Back to client</a>
@endsection