<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Test & Tag Compliance')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Top bar, shown only to logged-in users --}}
    @auth
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <div class="d-flex align-items-center gap-3">
                    <span class="navbar-brand">Test &amp; Tag Compliance</span>
                    @if (auth()->user()->isAdministrator())
                        <a href="{{ route('admin.clients.index') }}" class="text-light text-decoration-none">Clients</a>
                        <a href="{{ route('admin.jobs.index') }}" class="text-light text-decoration-none">Jobs</a>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-light small">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Log out</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="container py-4">
        {{-- One-time message after saving, e.g. "Client created." --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

</body>
</html>