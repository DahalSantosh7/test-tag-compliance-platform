@extends('layouts.app')

@section('title', 'Add Site')

@section('content')
    <h1 class="h3 mb-3">Add Site to {{ $client->name }}</h1>

    <form method="POST" action="{{ route('admin.sites.store', $client) }}" class="bg-white p-4 border rounded">
        @csrf
        @include('admin.sites.form')

        <button type="submit" class="btn btn-primary">Save site</button>
        <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection