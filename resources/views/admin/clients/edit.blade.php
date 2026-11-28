@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')
    <h1 class="h3 mb-3">Edit Client</h1>

    <form method="POST" action="{{ route('admin.clients.update', $client) }}" class="bg-white p-4 border rounded">
        @csrf
        @method('PUT')
        @include('admin.clients.form')

        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection