{{-- Site fields shared by the create and edit forms --}}
<div class="mb-3">
    <label for="name" class="form-label">Site name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $site->name) }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Address</label>
    <input type="text" id="address" name="address" value="{{ old('address', $site->address) }}"
           class="form-control @error('address') is-invalid @enderror" required>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
           @checked(old('is_active', $site->is_active ?? true))>
    <label for="is_active" class="form-check-label">Active</label>
</div>