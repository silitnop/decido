@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<div class="auth-card">
    <div class="logo"><span>D</span> Decido</div>
    <h1>Selamat Datang Kembali!</h1>
    <p class="muted">Masuk untuk menemukan pilihan makanan terbaik untukmu.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Tidak berhasil masuk</strong><br>
            Email, username, atau password salah. Periksa kembali dan coba lagi.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="lbl" for="email">Email atau Username</label>
        <input id="email" class="input @error('email') err @enderror" type="text" name="email"
               value="{{ old('email') }}" placeholder="Email atau username" required autofocus>

        <label class="lbl" for="password">Password</label>
        <div class="pw">
            <input id="password" class="input @error('password') err @enderror" type="password" name="password"
                   placeholder="Masukkan password" required>
            <button type="button" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Tampilkan password">👁</button>
        </div>

        <div class="auth-links">
            <label><input type="checkbox" name="remember"> Ingat Saya</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa Password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>

    <div class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></div>
</div>
@endsection
