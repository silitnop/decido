@extends('layouts.app')
@section('title', 'Beranda')
@section('heading')
    Selamat {{ now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 19 ? 'sore' : 'malam')) }}, {{ auth()->user()->name }}
@endsection
@section('subheading', 'Kamu yang memilih, Decido yang membantu memutuskan.')

@section('content')
{{-- Variabel dari controller: $totalFoods, $totalDecisions, $avgRating, $totalFavorites, $recentDecisions --}}
<div class="banner">
    <div>
        <h2>Bingung mau makan apa?</h2>
        <p class="muted">Isi kondisimu, kami pilihkan dari makanan yang sudah kamu simpan.</p>
    </div>
    <a href="{{ route('decision.form') }}" class="btn btn-primary">Bantu Aku Memilih</a>
</div>

<div class="stats">
    <div class="card stat"><b>{{ $totalFoods ?? 0 }}</b><span>Total makanan</span></div>
    <div class="card stat"><b>{{ $totalDecisions ?? 0 }}</b><span>Keputusan dibuat</span></div>
    <div class="card stat"><b>{{ number_format($avgRating ?? 0, 1, ',', '.') }}</b><span>Rating rata-rata</span></div>
    <div class="card stat"><b>{{ $totalFavorites ?? 0 }}</b><span>Favorit</span></div>
</div>

<div class="card">
    <h2>Keputusan terakhir</h2>
    @forelse ($recentDecisions ?? [] as $d)
        <div class="row">
            <div class="thumb">{{ strtoupper(substr($d->food->nama, 0, 1)) }}</div>
            <div class="grow"><b>{{ $d->food->nama }}</b><small>{{ ucfirst($d->food->kategori ?? 'Makanan') }}</small></div>
            <small>{{ $d->match_score }}% cocok</small>
            @include('partials.stars', ['value' => optional($d->rating)->rating])
        </div>
    @empty
        <p class="muted">Belum ada keputusan. Coba klik "Bantu Aku Memilih".</p>
    @endforelse
</div>
@endsection
