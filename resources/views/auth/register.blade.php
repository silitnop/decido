@extends('layouts.auth')
@section('title', __('Daftar'))

@section('content')
<div class="auth-card">
    <div class="logo"><span>D</span> Decido</div>
    <h1>{{ __('Buat Akun Baru') }}</h1>
    <p class="muted">{{ __('Simpan makanan favoritmu dan biarkan Decido membantu memilih.') }}</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label class="lbl" for="name">{{ __('Nama') }}</label>
        <input id="name" class="input @error('name') err @enderror" type="text" name="name"
               value="{{ old('name') }}" placeholder="{{ __('Nama lengkap') }}"
               required autofocus autocomplete="name">
        @error('name') <div class="err-text">{{ $message }}</div> @enderror

        <label class="lbl" for="email">{{ __('Email') }}</label>
        <input id="email" class="input @error('email') err @enderror" type="email" name="email"
               value="{{ old('email') }}" placeholder="nama@email.com"
               required autocomplete="username">
        @error('email') <div class="err-text">{{ $message }}</div> @enderror

        <label class="lbl" for="password">{{ __('Kata Sandi') }}</label>
        <div class="pw">
            <input id="password" class="input @error('password') err @enderror" type="password" name="password"
                   placeholder="{{ __('Masukkan kata sandi') }}" required autocomplete="new-password">
            <button type="button" onclick="const p=this.previousElementSibling;p.type=p.type==='password'?'text':'password'" aria-label="{{ __('Tampilkan kata sandi') }}">👁</button>
        </div>
        @error('password')
            <div class="err-text">{{ $message }}</div>
        @else
            <div class="hint">{{ __('Minimal 8 karakter.') }}</div>
        @enderror

        <label class="lbl" for="password_confirmation">{{ __('Konfirmasi Kata Sandi') }}</label>
        <div class="pw">
            <input id="password_confirmation" class="input @error('password') err @enderror" type="password"
                   name="password_confirmation" placeholder="{{ __('Ulangi kata sandi') }}"
                   required autocomplete="new-password">
            <button type="button" onclick="const p=this.previousElementSibling;p.type=p.type==='password'?'text':'password'" aria-label="{{ __('Tampilkan konfirmasi kata sandi') }}">👁</button>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top:24px">{{ __('Daftar') }}</button>
    </form>

    <div class="auth-foot">{{ __('Sudah Terdaftar?') }} <a href="{{ route('login') }}">{{ __('Masuk') }}</a></div>
</div>
@endsection
