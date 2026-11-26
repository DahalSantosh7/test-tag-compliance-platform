@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')
    <h1 class="h3">My Jobs</h1>
    <p>Welcome, {{ auth()->user()->name }}.</p>
@endsection