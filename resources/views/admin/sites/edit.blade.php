@extends('layouts.app')

@section('title', 'Edit Site')

@section('content')
    <h1 class="h3 mb-3">Edit Site for {{ $site->client->name }}</h1>

    <form method="POST" action="{{ route('admin.sites.update', $site) }}" class="bg-white p-4 border rounded">
        @csrf
        @method('PUT')
        @include('admin.sites.form')

        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="{{ route('admin.clients.show', $site->client_id) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection