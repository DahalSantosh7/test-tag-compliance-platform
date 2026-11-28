@extends('layouts.app')

@section('title', 'Add Client')

@section('content')
    <h1 class="h3 mb-3">Add Client</h1>

    <form method="POST" action="{{ route('admin.clients.store') }}" class="bg-white p-4 border rounded">
        @csrf
        @include('admin.clients.form')

        <button type="submit" class="btn btn-primary">Save client</button>
        <a href="{{ route('admin.clients.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection