@extends('layouts.app')

@section('title', 'Compliance Overview')

@section('content')
    <h1 class="h3">Compliance Overview</h1>
    <p>Welcome, {{ auth()->user()->name }}.</p>
@endsection