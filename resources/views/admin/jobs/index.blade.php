@extends('layouts.app')

@section('title', 'Jobs')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Upcoming Jobs</h1>
        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Book job</a>
    </div>

    @if ($jobs->isEmpty())
        <p>No upcoming jobs.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>Date</th><th>Client</th><th>Site</th><th>Technician</th><th>Notes</th></tr>
            </thead>
            <tbody>
                @foreach ($jobs as $job)
                    <tr>
                        <td>{{ $job->scheduled_for->format('d/m/Y') }}</td>
                        <td>{{ $job->site->client->name }}</td>
                        <td>{{ $job->site->name }}</td>
                        <td>{{ $job->technician->name }}</td>
                        <td>{{ $job->notes }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection