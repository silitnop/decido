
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

    

<!-- MOBILE MORE MENU -->
<div class="mobile-more-menu" id="mobileMoreMenu">
    <a href="{{ route('ai.index') }}"
       class="{{ request()->routeIs('ai.*') ? 'active' : '' }}">
        <span>✦</span> Tanya AI
    </a>

    <a href="{{ route('history.index') }}"
       class="{{ request()->routeIs('history.*', 'ratings.*') ? 'active' : '' }}">
        <span>◷</span> Riwayat
    </a>

    <a href="{{ route('calendar.index') }}"
       class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}">
        <span>▦</span> Kalender
    </a>

    <a href="{{ route('profile.edit') }}"
       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <span>☺</span> Profil
    </a>
</div>

<!-- MOBILE BOTTOM NAVIGATION -->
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

    <a href="{{ route('favorites.index') }}"
       class="{{ request()->routeIs('favorites.*') ? 'active' : '' }}">
        <span>♡</span>
        <small>Favorit</small>
    </a>

    <button type="button" class="mobile-nav-more"
            id="mobileMoreButton"
            aria-expanded="false"
            aria-controls="mobileMoreMenu">
        <span>☰</span>
        <small>Lainnya</small>
    </button>
</nav>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('mobileMoreButton');
    const menu = document.getElementById('mobileMoreMenu');

    if (!button || !menu) return;

    button.addEventListener('click', function () {
        const isOpen = menu.classList.toggle('show');

        button.classList.toggle('active', isOpen);
        button.setAttribute('aria-expanded', isOpen);
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            menu.classList.remove('show');
            button.classList.remove('active');
            button.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            menu.classList.remove('show');
            button.classList.remove('active');
            button.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>




    @stack('scripts')
</body>
</html>
