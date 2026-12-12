@extends('layouts.app')
@section('title', 'Favorit')
@section('heading', 'Makanan favoritmu')
@section('subheading', 'Makanan yang paling kamu suka, siap dipilih kapan saja.')

@push('styles')
<style>
    .fav-grid{grid-template-columns:repeat(auto-fill,minmax(300px,1fr))}
    .fav-img img{width:100%;height:100%;object-fit:cover}
    .fav-img .heart{background:rgba(255,255,255,.9);border-radius:999px;min-width:34px;height:34px;padding:0 8px}
    .fav-add{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;
        min-height:260px;border:2px dashed #C9D3CD;border-radius:20px;color:#5B6B66;text-decoration:none}
    .fav-add:hover{background:#E3EEE9}
</style>
@endpush

@section('content')
@php
    $rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.');
    $avgRating = $favorites->pluck('ratings_avg_rating')->filter()->avg();
    $avgPrice  = $favorites->avg('harga');
@endphp

@if ($favorites->isNotEmpty())
<div class="stats" style="margin-bottom:20px">
    <div class="card stat"><b>{{ $favorites->count() }}</b><span>Favorit</span></div>
    <div class="card stat"><b>{{ $avgRating ? number_format($avgRating, 1, ',', '.') : '-' }}</b><span>Rating rata-rata</span></div>
    <div class="card stat"><b>{{ $rp($avgPrice) }}</b><span>Harga rata-rata</span></div>
    <div class="card stat"><b>{{ $favorites->min('waktu_menit') }} mnt</b><span>Tercepat</span></div>
</div>
@endif

<div class="fav-grid">
    @forelse ($favorites as $food)
        <div class="fav-card">
            <div class="fav-img">
                @if ($food->gambar) <img src="{{ asset('storage/'.$food->gambar) }}" alt="{{ $food->nama }}"> @else {{ strtoupper(substr($food->nama, 0, 1)) }} @endif
                <form method="POST" action="{{ route('favorites.toggle', $food) }}">
                    @csrf <button class="heart" aria-label="Hapus dari favorit">♥</button>
                </form>
            </div>
            <div style="padding:14px 4px 0;display:flex;justify-content:space-between;align-items:flex-end;gap:8px">
                <div>
                    <b style="font-size:17px">{{ $food->nama }}</b>
                    <small class="muted" style="display:block">{{ ucfirst($food->kategori ?? 'Makanan') }}</small>
                    <small style="display:block;margin:2px 0">{{ $rp($food->harga) }} · {{ $food->waktu_menit }} menit</small>
                    @if ($food->ratings_count)
                        @include('partials.stars', ['value' => $food->ratings_avg_rating]) <small class="muted">({{ $food->ratings_count }})</small>
                    @else
                        <small class="muted">Belum dinilai</small>
                    @endif
                </div>
                <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm">Detail</a>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column:1/-1">
            <p class="muted" style="margin-bottom:12px">Belum ada favorit. Ketuk ikon ♡ di samping rating pada halaman Pilihanku untuk menandai makanan favoritmu.</p>
            <a href="{{ route('foods.index') }}" class="btn btn-primary">Buka Pilihanku</a>
        </div>
    @endforelse

    @if ($favorites->isNotEmpty())
        <a href="{{ route('foods.index') }}" class="fav-add">
            <span style="font-size:32px">♡</span>
            <b>Tambah favorit</b>
        </a>
    @endif
</div>
@endsection