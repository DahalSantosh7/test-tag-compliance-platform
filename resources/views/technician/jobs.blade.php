@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')
    <h1 class="h3 mb-3">My Jobs</h1>

    @if ($jobs->isEmpty())
        <p>No upcoming jobs.</p>
    @else
        @foreach ($jobs as $job)
            {{-- Card layout so the list is easy to read on a phone --}}
            <div class="card job-card mb-3">
                <div class="card-body">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>{{ $job->scheduled_for->format('D d/m/Y') }}
                    </div>
                    <div>
                        <i class="bi bi-building me-1" aria-hidden="true"></i>{{ $job->site->client->name }} – {{ $job->site->name }}
                    </div>
                    <div class="text-muted">
                        <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $job->site->address }}
                    </div>
                    @if ($job->notes)
                        <div class="small mt-2">{{ $job->notes }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
@endsection