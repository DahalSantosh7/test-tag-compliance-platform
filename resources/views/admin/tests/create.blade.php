@extends('layouts.app')

@section('title', 'Record Test')

@section('content')
    <h1 class="h3 mb-3">Record Test for {{ $appliance->tag_number }}</h1>

    <form method="POST" action="{{ route('admin.tests.store', $appliance) }}" class="bg-white p-4 border rounded">
        @csrf

        <div class="mb-3">
            <label for="test_category_id" class="form-label">Test</label>
            <select id="test_category_id" name="test_category_id"
                    class="form-select @error('test_category_id') is-invalid @enderror" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('test_category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('test_category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tested_on" class="form-label">Test date</label>
            <input type="date" id="tested_on" name="tested_on" value="{{ old('tested_on', now()->toDateString()) }}"
                   class="form-control @error('tested_on') is-invalid @enderror" required>
            @error('tested_on')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="result" class="form-label">Result</label>
            <select id="result" name="result" class="form-select" required>
                <option value="pass" @selected(old('result') === 'pass')>Pass</option>
                <option value="fail" @selected(old('result') === 'fail')>Fail</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="earth_continuity_ohms" class="form-label">Earth continuity (Ω)</label>
                <input type="number" step="0.01" id="earth_continuity_ohms" name="earth_continuity_ohms"
                       value="{{ old('earth_continuity_ohms') }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label for="insulation_resistance_mohms" class="form-label">Insulation resistance (MΩ)</label>
                <input type="number" step="0.01" id="insulation_resistance_mohms" name="insulation_resistance_mohms"
                       value="{{ old('insulation_resistance_mohms') }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label for="rcd_trip_time_ms" class="form-label">RCD trip time (ms)</label>
                <input type="number" id="rcd_trip_time_ms" name="rcd_trip_time_ms"
                       value="{{ old('rcd_trip_time_ms') }}" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes (optional)</label>
            <textarea id="notes" name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save test</button>
        <a href="{{ route('admin.tests.index', $appliance) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection