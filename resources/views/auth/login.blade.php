@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<div class="row align-items-center g-5 w-100 mx-0">

    {{-- Brand panel, hidden on small screens --}}
    <div class="col-lg-6 d-none d-lg-block brand-panel">
        <img src="{{ asset('images/logo.png') }}" alt="Wellington Test & Tag logo" height="120" class="mb-4">
        <h1 class="display-6 fw-bold mb-3">Compliance made simple</h1>
        <p class="lead mb-4">Every test, every due date and every client site in one place.</p>
        <ul class="list-unstyled fs-5">
            <li class="mb-2"><i class="bi bi-calendar-check me-2" aria-hidden="true"></i>Retest dates calculated automatically</li>
            <li class="mb-2"><i class="bi bi-shield-lock me-2" aria-hidden="true"></i>Secure, permanent test history</li>
            <li class="mb-2"><i class="bi bi-building me-2" aria-hidden="true"></i>Each client sees only their own sites</li>
        </ul>
    </div>

    <div class="col-lg-5 offset-lg-1 col-md-8 mx-auto">
        <div class="card login-card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    {{-- Logo shown here only on small screens, where the brand panel is hidden --}}
                    <img src="{{ asset('images/logo.png') }}" alt="Wellington Test & Tag logo" height="90" class="mb-3 d-lg-none">
                    <h1 class="h4">Compliance Portal</h1>
                    <p class="text-muted mb-0">Log in to continue</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Log in
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection