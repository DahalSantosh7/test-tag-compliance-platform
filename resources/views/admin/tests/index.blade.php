@extends('layouts.app')

@section('title', 'Test History')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $appliance->tag_number }}: {{ $appliance->description }}</h1>
        <a href="{{ route('admin.tests.create', $appliance) }}" class="btn btn-primary">Record test</a>
    </div>

    <p>
        <strong>Site:</strong> {{ $appliance->site->name }} &nbsp;
        <strong>Environment:</strong> {{ $appliance->environment->name }} &nbsp;
        <strong>Status:</strong> {{ str_replace('_', ' ', $appliance->service_status) }}
    </p>

    @if ($records->isEmpty())
        <p>No tests recorded yet.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Test</th>
                    <th>Result</th>
                    <th>Earth (Ω)</th>
                    <th>Insulation (MΩ)</th>
                    <th>RCD (ms)</th>
                    <th>Next due</th>
                    <th>Recorded by</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->tested_on->format('d/m/Y') }}</td>
                        <td>{{ $record->testCategory->name }}</td>
                        <td>{{ ucfirst($record->result) }}</td>
                        <td>{{ $record->earth_continuity_ohms }}</td>
                        <td>{{ $record->insulation_resistance_mohms }}</td>
                        <td>{{ $record->rcd_trip_time_ms }}</td>
                        <td>{{ $record->next_due_date->format('d/m/Y') }}</td>
                        <td>{{ $record->user->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.appliances.index', $appliance->site_id) }}">&larr; Back to appliances</a>
@endsection