@extends('layouts.app')
@section('title', 'Profil')
@section('heading', 'Profil')
@section('subheading', 'Kelola data akun dan keamanan kamu.')

@section('content')
{{-- Variabel: $user (user yang sedang login) --}}
@php
    $pwErr  = $errors->getBag('updatePassword');
    $delErr = $errors->getBag('userDeletion');
@endphp

<div class="grid-2">
    <div>
        {{-- Informasi akun --}}
        <div class="card">
            <h2>Informasi akun</h2>
            <p class="muted" style="margin-bottom:8px">Ubah nama dan email yang kamu pakai untuk masuk.</p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <label class="lbl" for="name">Nama</label>
                <input id="name" name="name" class="input @error('name') err @enderror"
                       value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name') <div class="err-text">{{ $message }}</div> @enderror

                <label class="lbl" for="email">Email</label>
                <input id="email" name="email" type="email" class="input @error('email') err @enderror"
                       value="{{ old('email', $user->email) }}" required autocomplete="email">
                @error('email') <div class="err-text">{{ $message }}</div> @enderror

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
            </form>
        </div>

        {{-- Ganti password --}}
        <div class="card" style="margin-top:24px">
            <h2>Ganti password</h2>
            <p class="muted" style="margin-bottom:8px">Gunakan password yang panjang dan sulit ditebak.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <label class="lbl" for="current_password">Password saat ini</label>
                <input id="current_password" name="current_password" type="password"
                       class="input @if ($pwErr->has('current_password')) err @endif" autocomplete="current-password">
                @if ($pwErr->has('current_password')) <div class="err-text">{{ $pwErr->first('current_password') }}</div> @endif

                <div class="cols">
                    <div>
                        <label class="lbl" for="password">Password baru</label>
                        <input id="password" name="password" type="password"
                               class="input @if ($pwErr->has('password')) err @endif" autocomplete="new-password">
                        @if ($pwErr->has('password')) <div class="err-text">{{ $pwErr->first('password') }}</div> @endif
                    </div>
                    <div>
                        <label class="lbl" for="password_confirmation">Ulangi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               class="input" autocomplete="new-password">
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Perbarui password</button>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="card">
            <div style="display:flex;align-items:center;gap:14px">
                <div class="avatar" style="width:56px;height:56px;font-size:20px">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <b>{{ $user->name }}</b>
                    <div class="muted">{{ $user->email }}</div>
                </div>
            </div>
            <div class="muted" style="margin-top:16px">Bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}</div>
        </div>

        {{-- Hapus akun --}}
        <div class="card" style="margin-top:24px">
            <h2>Hapus akun</h2>
            <p class="muted">Semua makanan, riwayat keputusan, rating, dan favorit milikmu ikut terhapus. Tindakan ini tidak bisa dibatalkan.</p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('Yakin ingin menghapus akun? Data tidak bisa dikembalikan.')">
                @csrf
                @method('DELETE')

                <label class="lbl" for="delete_password">Masukkan password untuk konfirmasi</label>
                <input id="delete_password" name="password" type="password"
                       class="input @if ($delErr->has('password')) err @endif" autocomplete="current-password">
                @if ($delErr->has('password')) <div class="err-text">{{ $delErr->first('password') }}</div> @endif

                <div class="actions">
                    <button type="submit" class="btn btn-danger">Hapus akun saya</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection