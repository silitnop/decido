@extends('layouts.app')
@section('title', 'Favorit')
@section('heading', 'Makanan favoritmu')

@section('content')
{{-- Variabel: $favorites (collection Food, pakai withAvg('ratings','rating')->withCount('ratings')) --}}
<div class="fav-grid">
    @forelse ($favorites as $food)
        <div class="fav-card">
            <div class="fav-img">
                @if ($food->gambar) <img src="{{ asset('storage/'.$food->gambar) }}" alt="{{ $food->nama }}"> @else {{ strtoupper(substr($food->nama, 0, 1)) }} @endif
                <form method="POST" action="{{ route('favorites.toggle', $food) }}">
                    @csrf <button class="heart" aria-label="Hapus dari favorit">♥</button>
                </form>
            </div>
            <div style="padding:14px 4px 0;display:flex;justify-content:space-between;align-items:flex-end">
                <div>
                    <b style="font-size:17px">{{ $food->nama }}</b>
                    <small class="muted" style="display:block">{{ ucfirst($food->kategori ?? 'Makanan') }}</small>
                    @include('partials.stars', ['value' => $food->ratings_avg_rating]) <small class="muted">({{ $food->ratings_count }})</small>
                </div>
                <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm">Detail</a>
            </div>
        </div>
    @empty
        <p class="muted">Belum ada favorit. Simpan makanan sebagai favorit saat menambahkannya.</p>
    @endforelse
</div>
@endsection
