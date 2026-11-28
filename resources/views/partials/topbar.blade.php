<header class="topbar">
    <div>
        <h1>@yield('heading')</h1>
        @hasSection('subheading')
            <p class="muted">@yield('subheading')</p>
        @endif
    </div>
    <div class="topbar-right">
        @yield('actions')
        <div class="user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            {{ auth()->user()->name }}
        </div>
    </div>
</header>
