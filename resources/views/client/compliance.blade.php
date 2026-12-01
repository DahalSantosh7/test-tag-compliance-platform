@extends('layouts.app')

@section('title', 'Compliance Overview')

@section('content')
    <h1 class="h3 mb-3">Compliance Overview{{ $client ? ': ' . $client->name : '' }}</h1>

    @if (! $client)
        <p>Your account is not linked to an organisation yet. Please contact the administrator.</p>
    @elseif ($records->isEmpty())
        <p>No test records yet.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Site</th>
                    <th>Tag</th>
                    <th>Description</th>
                    <th>Test</th>
                    <th>Last tested</th>
                    <th>Next due</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    @php
                        // Overdue if the due date has passed, due soon if within 30 days
                        if ($record->next_due_date->lt(today())) {
                            $status = ['Overdue', 'danger'];
                        } elseif ($record->next_due_date->lte(today()->addDays(30))) {
                            $status = ['Due soon', 'warning'];
                        } else {
                            $status = ['Up to date', 'success'];
                        }
                    @endphp
                    <tr>
                        <td>{{ $record->appliance->site->name }}</td>
                        <td>{{ $record->appliance->tag_number }}</td>
                        <td>{{ $record->appliance->description }}</td>
                        <td>{{ $record->testCategory->name }}</td>
                        <td>{{ $record->tested_on->format('d/m/Y') }}</td>
                        <td>{{ $record->next_due_date->format('d/m/Y') }}</td>
                        <td><span class="badge text-bg-{{ $status[1] }}">{{ $status[0] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection