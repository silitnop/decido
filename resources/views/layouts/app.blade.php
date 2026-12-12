
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Decido') · Decido</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/decido.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.topbar')
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <nav class="mobile-nav">
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>⌂</span>
            <small>Beranda</small>
        </a>

        <a href="{{ route('foods.index') }}"
           class="{{ request()->routeIs('foods.*') ? 'active' : '' }}">
            <span>☷</span>
            <small>Pilihanku</small>
        </a>

        <a href="{{ route('decision.form') }}"
           class="mobile-nav-decision {{ request()->routeIs('decision.*') ? 'active' : '' }}">
            <span>⚡</span>
            <small>Decide</small>
        </a>

        <a href="{{ route('ai.index') }}"
           class="{{ request()->routeIs('ai.*') ? 'active' : '' }}">
            <span>✦</span>
            <small>Tanya AI</small>
        </a>

        <a href="{{ route('history.index') }}"
           class="{{ request()->routeIs('history.*', 'ratings.*') ? 'active' : '' }}">
            <span>◷</span>
            <small>Riwayat</small>
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
