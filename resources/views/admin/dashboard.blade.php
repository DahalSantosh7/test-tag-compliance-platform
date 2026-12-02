@extends('layouts.app')

@section('title', 'Administrator Dashboard')

@section('content')
    <h1 class="h3 mb-4">Administrator Dashboard</h1>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card stat-overdue">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $overdue->count() }}</div>
                            <div>Overdue</div>
                        </div>
                        <i class="bi bi-exclamation-triangle text-danger" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card stat-soon">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $dueSoon->count() }}</div>
                            <div>Due in 30 days</div>
                        </div>
                        <i class="bi bi-clock-history text-warning" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card stat-failed">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-number">{{ $failed->count() }}</div>
                            <div>Failed / out of service</div>
                        </div>
                        <i class="bi bi-x-octagon text-secondary" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
      </div>

    @foreach (['Overdue' => $overdue, 'Due in the next 30 days' => $dueSoon] as $heading => $records)
        <h2 class="h5">{{ $heading }}</h2>
        @if ($records->isEmpty())
            <p>None.</p>
        @else
            <table class="table table-bordered bg-white">
                <thead>
                    <tr><th>Tag</th><th>Description</th><th>Client</th><th>Site</th><th>Test</th><th>Due</th></tr>
                </thead>
                <tbody>
                    @foreach ($records as $record)
                        <tr>
                            <td><a href="{{ route('admin.tests.index', $record->appliance) }}">{{ $record->appliance->tag_number }}</a></td>
                            <td>{{ $record->appliance->description }}</td>
                            <td>{{ $record->appliance->site->client->name }}</td>
                            <td>{{ $record->appliance->site->name }}</td>
                            <td>{{ $record->testCategory->name }}</td>
                            <td>{{ $record->next_due_date->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach

    <h2 class="h5">Failed / out of service</h2>
    @if ($failed->isEmpty())
        <p>None.</p>
    @else
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>Tag</th><th>Description</th><th>Client</th><th>Site</th></tr>
            </thead>
            <tbody>
                @foreach ($failed as $appliance)
                    <tr>
                        <td><a href="{{ route('admin.tests.index', $appliance) }}">{{ $appliance->tag_number }}</a></td>
                        <td>{{ $appliance->description }}</td>
                        <td>{{ $appliance->site->client->name }}</td>
                        <td>{{ $appliance->site->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection