@extends('layouts.app')

@section('title', 'Book Job')

@section('content')
    <h1 class="h3 mb-3">Book Job</h1>

    <form method="POST" action="{{ route('admin.jobs.store') }}" class="bg-white p-4 border rounded">
        @csrf

        <div class="mb-3">
            <label for="site_id" class="form-label">Site</label>
            <select id="site_id" name="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                @foreach ($sites as $site)
                    <option value="{{ $site->id }}" @selected(old('site_id') == $site->id)>
                        {{ $site->client->name }} – {{ $site->name }}
                    </option>
                @endforeach
            </select>
            @error('site_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="technician_id" class="form-label">Technician</label>
            <select id="technician_id" name="technician_id" class="form-select @error('technician_id') is-invalid @enderror" required>
                @foreach ($technicians as $technician)
                    <option value="{{ $technician->id }}" @selected(old('technician_id') == $technician->id)>{{ $technician->name }}</option>
                @endforeach
            </select>
            @error('technician_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="scheduled_for" class="form-label">Date</label>
            <input type="date" id="scheduled_for" name="scheduled_for" value="{{ old('scheduled_for') }}"
                   class="form-control @error('scheduled_for') is-invalid @enderror" required>
            @error('scheduled_for')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes (optional)</label>
            <textarea id="notes" name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Book job</button>
        <a href="{{ route('admin.jobs.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection