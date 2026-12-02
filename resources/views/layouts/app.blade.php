<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Test & Tag Compliance')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- Brand styles, loaded after Bootstrap so they take priority --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 @guest guest-page @endguest">

    {{-- Top bar, shown only to logged-in users --}}
    @auth
        <nav class="navbar app-navbar">
            <div class="container">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a href="{{ route('dashboard') }}" class="navbar-brand d-flex align-items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Wellington Test & Tag logo" height="40">
                        Compliance
                    </a>
                    @if (auth()->user()->isAdministrator())
                        <a href="{{ route('admin.clients.index') }}"><i class="bi bi-people me-1" aria-hidden="true"></i>Clients</a>
                        <a href="{{ route('admin.jobs.index') }}"><i class="bi bi-calendar-event me-1" aria-hidden="true"></i>Jobs</a>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="small"><i class="bi bi-person-circle me-1" aria-hidden="true"></i>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-logout">
                            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Log out
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="container py-4 flex-grow-1">
        {{-- One-time message after saving, e.g. "Client created." --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @auth
        <footer class="app-footer py-3">
            <div class="container d-flex justify-content-between flex-wrap gap-2">
                <span>Wellington Test &amp; Tag – Compliance Portal</span>
                <span>Testing to AS/NZS 3760:2022</span>
            </div>
        </footer>
    @endauth

</body>
</html>