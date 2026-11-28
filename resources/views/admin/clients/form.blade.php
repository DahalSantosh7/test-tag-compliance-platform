{{-- Client fields shared by the create and edit forms --}}
<div class="mb-3">
    <label for="name" class="form-label">Client name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="billing_email" class="form-label">Billing email</label>
    <input type="email" id="billing_email" name="billing_email" value="{{ old('billing_email', $client->billing_email) }}"
           class="form-control @error('billing_email') is-invalid @enderror">
    @error('billing_email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="billing_address" class="form-label">Billing address</label>
    <input type="text" id="billing_address" name="billing_address" value="{{ old('billing_address', $client->billing_address) }}"
           class="form-control @error('billing_address') is-invalid @enderror">
    @error('billing_address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input"
           @checked(old('is_active', $client->is_active ?? true))>
    <label for="is_active" class="form-check-label">Active</label>
</div>