@extends('layouts.app')
@section('title', 'Tambah makanan')
@section('heading', 'Makanan apa yang biasa kamu makan?')
@section('subheading', 'Decido memilih dari makanan yang sudah kamu kenal. Tambahkan minimal 3 makanan supaya rekomendasi pertamamu bisa jalan.')

@section('content')
{{-- Variabel: $foods (makanan milik user, collection) --}}
@php $count = $foods->count(); @endphp
<div class="grid-2">
    <div class="card">
        <h2>Tambah makanan</h2>
        <p class="muted" style="margin-bottom:16px">Pilih cepat, atau isi sendiri di bawah.</p>
        @include('foods._form', ['food' => null, 'action' => route('foods.store'), 'method' => 'POST'])
    </div>

    <div>
        <div class="card">
            <h2>Sudah ditambahkan</h2>
            <small class="muted">{{ $count }} dari 3 minimal</small>
            <div class="progress"><i style="width:{{ min(100, $count / 3 * 100) }}%"></i></div>
            @foreach ($foods as $f)
                <div class="row">
                    <div class="thumb" style="width:40px;height:40px;font-size:14px">{{ strtoupper(substr($f->nama, 0, 1)) }}</div>
                    <div class="grow"><b>{{ $f->nama }}</b><small>Rp{{ number_format($f->harga, 0, ',', '.') }} · {{ $f->waktu_menit }} menit</small></div>
                    <a href="{{ route('foods.edit', $f) }}" class="btn btn-sm">Ubah</a>
                </div>
            @endforeach
            @if ($count < 3)
                <div class="dashed">Tambahkan {{ 3 - $count }} makanan lagi</div>
            @endif
        </div>

        <div class="note" style="background:var(--sage)">
            <b>Tidak perlu lengkap</b><br>
            Harga dan waktu cukup perkiraan dari pengalamanmu. Rating dan catatan baru diisi setelah makan.
        </div>
    </div>
</div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px">
    <a href="{{ route('dashboard') }}" style="text-decoration:underline;color:var(--teal-dark)">Lewati dulu</a>
    <div style="display:flex;align-items:center;gap:14px">
        @if ($count < 3) <span class="muted">Tambah {{ 3 - $count }} lagi untuk lanjut</span> @endif
        <a href="{{ route('dashboard') }}" class="btn btn-primary {{ $count < 3 ? 'disabled' : '' }}" @if ($count < 3) aria-disabled="true" onclick="return false" @endif>Selesai, ke Beranda</a>
    </div>
</div>
@endsection
