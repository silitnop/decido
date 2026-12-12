@extends('layouts.auth')
@section('title', 'Atur Ulang Password')

@section('content')
<div class="auth-card">
    <div class="logo"><span>D</span> Decido</div>
    <h1>Atur Ulang Password</h1>
    <p class="muted">Buat password baru untuk mengamankan akunmu.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <label class="lbl" for="email">Alamat Email</label>
        <input id="email" class="input @error('email') err @enderror" type="email" name="email"
               value="{{ old('email', $request->email) }}" required autofocus>

        <label class="lbl" for="password">Password Baru</label>
        <div class="pw">
            <input id="password" class="input @error('password') err @enderror" type="password" name="password"
                   placeholder="Masukkan password baru" required>
            <button type="button" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Tampilkan password">👁</button>
        </div>

        <label class="lbl" for="password_confirmation">Konfirmasi Password</label>
        <div class="pw">
            <input id="password_confirmation" class="input @error('password_confirmation') err @enderror" type="password" name="password_confirmation"
                   placeholder="Ulangi password baru" required>
            <button type="button" onclick="const p=document.getElementById('password_confirmation');p.type=p.type==='password'?'text':'password'" aria-label="Tampilkan password">👁</button>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 16px;">Simpan Password Baru</button>
    </form>
</div>
@endsection
