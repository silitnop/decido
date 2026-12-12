@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
<div class="auth-card">
    <div class="logo"><span>D</span> Decido</div>
    <h1>Lupa Password?</h1>
    <p class="muted">Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.</p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first('email') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label class="lbl" for="email">Alamat Email</label>
        <input id="email" class="input @error('email') err @enderror" type="email" name="email"
               value="{{ old('email') }}" placeholder="Masukkan email terdaftar" required autofocus>

        <button type="submit" class="btn btn-primary" style="margin-top: 16px;">Kirim Tautan Reset Sandi</button>
    </form>

    <div class="auth-foot">Sudah ingat password? <a href="{{ route('login') }}">Masuk sekarang</a></div>
</div>
@endsection
