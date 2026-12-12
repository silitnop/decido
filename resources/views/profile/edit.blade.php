@extends('layouts.app')
@section('title', __('Profil'))
@section('heading', __('Profil'))
@section('subheading', __('Kelola data akun dan keamanan kamu.'))

@push('styles')
<style>
    .profile{max-width:980px}

    /* Kartu identitas: hijau tua seperti sidebar */
    .profile-id{display:flex;align-items:center;gap:22px;background:var(--green);color:#fff;border-radius:20px;padding:28px 32px;margin-bottom:8px}
    .profile-id .initial{width:84px;height:84px;flex:none;border-radius:22px;background:#7FB3A8;color:var(--green);display:grid;place-items:center;font-size:36px;font-weight:700}
    .profile-id .who{min-width:0;flex:1}
    .profile-id .name{font-size:24px;font-weight:700;line-height:1.25;overflow-wrap:anywhere}
    .profile-id .email{margin-top:4px;font-size:14px;color:#C9DAD3;overflow-wrap:anywhere}
    .profile-id .since{flex:none;text-align:right;font-size:13px;color:#C9DAD3}
    .profile-id .since b{display:block;margin-top:2px;color:#fff;font-size:15px;font-weight:600}

    /* Setiap bagian: penjelasan di kiri, form di kanan */
    .p-section{display:grid;grid-template-columns:260px 1fr;gap:32px;padding:32px 0;border-bottom:1px solid var(--line)}
    .p-section:last-child{border-bottom:0}
    .p-section .about h2{font-size:17px;margin:0 0 6px}
    .p-section .about p{margin:0;font-size:14px;line-height:1.6;color:var(--muted)}
    .p-section .card{padding:8px 24px 24px}
    .p-section .actions{justify-content:flex-end;margin-top:20px}
    .pw .input{padding-right:44px}
    .btn:focus-visible,.pw button:focus-visible,.danger summary:focus-visible{outline:2px solid var(--teal);outline-offset:2px}

    /* Zona hapus akun */
    .danger .about h2{color:var(--danger)}
    .danger .card{border-color:#F0CFC8}
    .danger summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:16px;padding-top:16px;font-size:14px}
    .danger summary::-webkit-details-marker{display:none}
    .danger summary .btn{pointer-events:none}
    .danger details[open] summary .btn{display:none}
    .danger .warn{background:#FBEDE9;color:var(--danger);border-radius:10px;padding:12px 14px;font-size:13px;line-height:1.5;margin-top:16px}
    .btn-danger-solid{background:var(--danger);border-color:var(--danger);color:#fff}
    .btn-danger-solid:hover{background:#8E1E18;border-color:#8E1E18}

    @media(max-width:900px){
        .p-section{grid-template-columns:1fr;gap:14px;padding:24px 0}
    }
    @media(max-width:600px){
        .profile-id{flex-wrap:wrap;padding:24px}
        .profile-id .initial{width:64px;height:64px;font-size:28px;border-radius:18px}
        .profile-id .since{flex-basis:100%;text-align:left;padding-top:14px;border-top:1px solid rgba(255,255,255,.15)}
        .p-section .card{padding:4px 18px 20px}
        .p-section .actions .btn{width:100%}
    }
</style>
@endpush

@section('content')
@php
    $pwErr  = $errors->getBag('updatePassword');
    $delErr = $errors->getBag('userDeletion');
@endphp

<div class="profile">
    {{-- Kartu identitas --}}
    <div class="profile-id">
        <div class="initial" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div class="who">
            <div class="name">{{ $user->name }}</div>
            <div class="email">{{ $user->email }}</div>
        </div>
        <div class="since">
            {{ __('Bergabung sejak') }}
            <b>{{ $user->created_at->translatedFormat('j F Y') }}</b>
        </div>
    </div>

    {{-- Informasi akun --}}
    <section class="p-section">
        <div class="about">
            <h2>{{ __('Informasi akun') }}</h2>
            <p>{{ __('Nama tampil di beranda dan sidebar. Email dipakai untuk masuk ke Decido.') }}</p>
        </div>
        <div class="card">
            <form method="POST" action="{{ route('profile.update') }}" id="profile-form">
                @csrf
                @method('PATCH')

                <div class="cols">
                    <div>
                        <label class="lbl" for="name">{{ __('Nama') }}</label>
                        <input id="name" name="name" class="input @error('name') err @enderror"
                               value="{{ old('name', $user->name) }}" data-initial="{{ $user->name }}"
                               required autocomplete="name">
                        @error('name') <div class="err-text">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="lbl" for="email">{{ __('Email') }}</label>
                        <input id="email" name="email" type="email" class="input @error('email') err @enderror"
                               value="{{ old('email', $user->email) }}" data-initial="{{ $user->email }}"
                               required autocomplete="email">
                        @error('email') <div class="err-text">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary" id="profile-save">{{ __('Simpan perubahan') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- Ganti kata sandi --}}
    <section class="p-section">
        <div class="about">
            <h2>{{ __('Kata sandi') }}</h2>
            <p>{{ __('Masukkan kata sandi lama dulu, lalu buat yang baru. Gunakan yang panjang dan sulit ditebak.') }}</p>
        </div>
        <div class="card">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <label class="lbl" for="current_password">{{ __('Kata sandi saat ini') }}</label>
                <div class="pw">
                    <input id="current_password" name="current_password" type="password"
                           class="input @if ($pwErr->has('current_password')) err @endif"
                           autocomplete="current-password">
                    <button type="button" data-toggle-pw aria-label="{{ __('Tampilkan kata sandi saat ini') }}">👁</button>
                </div>
                @if ($pwErr->has('current_password'))
                    <div class="err-text">{{ $pwErr->first('current_password') }}</div>
                @endif

                <div class="cols">
                    <div>
                        <label class="lbl" for="password">{{ __('Kata sandi baru') }}</label>
                        <div class="pw">
                            <input id="password" name="password" type="password"
                                   class="input @if ($pwErr->has('password')) err @endif"
                                   autocomplete="new-password">
                            <button type="button" data-toggle-pw aria-label="{{ __('Tampilkan kata sandi baru') }}">👁</button>
                        </div>
                        @if ($pwErr->has('password'))
                            <div class="err-text">{{ $pwErr->first('password') }}</div>
                        @else
                            <div class="hint">{{ __('Minimal 8 karakter.') }}</div>
                        @endif
                    </div>
                    <div>
                        <label class="lbl" for="password_confirmation">{{ __('Ulangi kata sandi baru') }}</label>
                        <div class="pw">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   class="input @if ($pwErr->has('password')) err @endif"
                                   autocomplete="new-password">
                            <button type="button" data-toggle-pw aria-label="{{ __('Tampilkan ulangan kata sandi baru') }}">👁</button>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">{{ __('Ganti kata sandi') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- Hapus akun --}}
    <section class="p-section danger">
        <div class="about">
            <h2>{{ __('Hapus akun') }}</h2>
            <p>{{ __('Akun dan semua datamu dihapus permanen dari Decido.') }}</p>
        </div>
        <div class="card">
            <details @if ($delErr->any()) open @endif>
                <summary>
                    <span class="muted">{{ __('Makanan, riwayat keputusan, rating, dan favorit ikut terhapus.') }}</span>
                    <span class="btn btn-danger btn-sm">{{ __('Hapus akun') }}</span>
                </summary>

                <div class="warn">{{ __('Tindakan ini tidak bisa dibatalkan. Masukkan kata sandi kamu untuk melanjutkan.') }}</div>

                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm(@js(__('Yakin ingin menghapus akun? Data tidak bisa dikembalikan.')))">
                    @csrf
                    @method('DELETE')

                    <label class="lbl" for="delete_password">{{ __('Kata sandi') }}</label>
                    <div class="pw">
                        <input id="delete_password" name="password" type="password"
                               class="input @if ($delErr->has('password')) err @endif"
                               autocomplete="current-password">
                        <button type="button" data-toggle-pw aria-label="{{ __('Tampilkan kata sandi') }}">👁</button>
                    </div>
                    @if ($delErr->has('password'))
                        <div class="err-text">{{ $delErr->first('password') }}</div>
                    @endif

                    <div class="actions">
                        <button type="submit" class="btn btn-danger-solid">{{ __('Hapus akun permanen') }}</button>
                    </div>
                </form>
            </details>
        </div>
    </section>

    {{-- Keluar akun--}}
<section class="p-section mobile-logout">
    <div class="about">
        <h2>{{ __('Keluar akun') }}</h2>
        <p>{{ __('Keluar dari akun Decido di perangkat ini.') }}</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('logout', [], false) }}">
            @csrf
            <div class="actions">

                <span class="muted">Akhiri sesi Decido di perangkat ini. Kamu perlu login kembali untuk mengakses akunmu.</span>
                <button type="submit" class="btn btn-danger">
                    {{ __('Keluar') }}
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Tombol 👁: tampilkan / sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = btn.previousElementSibling;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // "Simpan perubahan" baru aktif kalau nama atau email diubah
    (function () {
        var form = document.getElementById('profile-form');
        var save = document.getElementById('profile-save');
        var fields = form.querySelectorAll('[data-initial]');
        function update() {
            var changed = Array.prototype.some.call(fields, function (f) {
                return f.value.trim() !== f.dataset.initial;
            });
            save.disabled = !changed;
        }
        fields.forEach(function (f) { f.addEventListener('input', update); });
        update();
    })();
</script>
@endpush
