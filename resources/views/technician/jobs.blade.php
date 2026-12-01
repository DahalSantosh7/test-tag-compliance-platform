@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')
    <h1 class="h3 mb-3">My Jobs</h1>

    @if ($jobs->isEmpty())
        <p>No upcoming jobs.</p>
    @else
        @foreach ($jobs as $job)
            {{-- Card layout so the list is easy to read on a phone --}}
            <div class="card mb-2">
                <div class="card-body">
                    <div class="fw-bold">{{ $job->scheduled_for->format('D d/m/Y') }}</div>
                    <div>{{ $job->site->client->name }} – {{ $job->site->name }}</div>
                    <div class="text-muted">{{ $job->site->address }}</div>
                    @if ($job->notes)
                        <div class="small mt-1">{{ $job->notes }}</div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
@endsection