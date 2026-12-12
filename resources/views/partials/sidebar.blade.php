<aside class="sidebar">
    <div class="logo"><span>D</span> Decido</div>

    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">⌂ Beranda</a>
        <a href="{{ route('foods.index') }}" class="{{ request()->routeIs('foods.*') ? 'active' : '' }}">≡ Pilihanku</a>
        <a href="{{ route('decision.form') }}" class="{{ request()->routeIs('decision.*') ? 'active' : '' }}">⚄ Decide For Me</a>
        <a href="{{ route('ai.index') }}" class="{{ request()->routeIs('ai.*') ? 'active' : '' }}">✦ Tanya AI</a>
        <a href="{{ route('history.index') }}" class="{{ request()->routeIs('history.*', 'ratings.*') ? 'active' : '' }}">◷ Riwayat</a>
        <a href="{{ route('calendar.index') }}" class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}">▦ Kalender</a>
        <a href="{{ route('favorites.index') }}" class="{{ request()->routeIs('favorites.*') ? 'active' : '' }}">♡ Favorit</a>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">☺ Profil</a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('profile.edit') }}" class="link-btn">Pengaturan</a>
        <form method="POST" action="{{ route('logout',[],false) }}">
            @csrf
            <button type="submit" class="link-btn">Keluar</button>
        </form>
    </div>
</aside>
