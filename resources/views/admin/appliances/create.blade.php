@extends('layouts.app')

@section('title', 'Add Appliance')

@section('content')
    <h1 class="h3 mb-3">Add Appliance to {{ $site->name }}</h1>

    <form method="POST" action="{{ route('admin.appliances.store', $site) }}" class="bg-white p-4 border rounded">
        @csrf

        <div class="mb-3">
            <label for="tag_number" class="form-label">Tag number</label>
            <input type="text" id="tag_number" name="tag_number" value="{{ old('tag_number') }}"
                   class="form-control @error('tag_number') is-invalid @enderror" required>
            @error('tag_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" id="description" name="description" value="{{ old('description') }}"
                   class="form-control @error('description') is-invalid @enderror" required>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location (optional)</label>
            <input type="text" id="location" name="location" value="{{ old('location') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="equipment_type" class="form-label">Equipment type</label>
            <select id="equipment_type" name="equipment_type" class="form-select" required>
                @foreach (\App\Models\Appliance::EQUIPMENT_TYPES as $type)
                    <option value="{{ $type }}" @selected(old('equipment_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="insulation_class" class="form-label">Insulation class</label>
            <select id="insulation_class" name="insulation_class" class="form-select" required>
                @foreach (\App\Models\Appliance::INSULATION_CLASSES as $class)
                    <option value="{{ $class }}" @selected(old('insulation_class') === $class)>{{ $class }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="environment_id" class="form-label">Environment</label>
            <select id="environment_id" name="environment_id" class="form-select" required>
                @foreach ($environments as $environment)
                    <option value="{{ $environment->id }}" @selected(old('environment_id') == $environment->id)>{{ $environment->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Save appliance</button>
        <a href="{{ route('admin.appliances.index', $site) }}" class="btn btn-link">Cancel</a>
    </form>
@endsection