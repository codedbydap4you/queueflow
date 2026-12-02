<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QueueFlow - Sistem Antrian Pasien')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <div>
                <a href="{{ route('home') }}" class="brand">QueueFlow</a>
                <span class="brand-subtitle">Sistem Antrian Pasien Rumah Sakit</span>
            </div>

            <div class="nav-actions">
                @yield('nav-actions')
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
