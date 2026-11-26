@extends('layouts.app')

@section('title', 'Administrator Dashboard')

@section('content')
    <h1 class="h3">Administrator Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}.</p>
@endsection