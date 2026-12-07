@extends('layouts.app')
@section('title', 'Beranda')
@section('heading')
    Selamat {{ now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 19 ? 'sore' : 'malam')) }}, {{ auth()->user()->name }}
@endsection
@section('subheading', 'Kamu yang memilih, Decido yang membantu memutuskan.')

@push('styles')
<style>
    .bars{display:flex;align-items:flex-end;gap:8px;height:96px;margin-top:14px}
    .bars .col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:6px}
    .bars .bar{width:100%;max-width:34px;border-radius:6px 6px 0 0;background:#2F6B5D;min-height:3px}
    .bars .bar.zero{background:#D5D0C3}
    .bars small{font-size:11px;color:#5B6B66}
</style>
@endpush

@section('content')
@php $rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'); $max = max(1, $week->max('total')); @endphp

<div class="banner">
    <div>
        <h2>Bingung mau makan apa?</h2>
        <p class="muted">Isi kondisimu, kami pilihkan dari makanan yang sudah kamu simpan.</p>
    </div>
    <a href="{{ route('decision.form') }}" class="btn btn-primary">Bantu Aku Memilih</a>
</div>

<div class="stats">
    <div class="card stat"><b>{{ $totalFoods }}</b><span>Total makanan</span></div>
    <div class="card stat"><b>{{ $totalDecisions }}</b><span>Keputusan dibuat</span></div>
    <div class="card stat"><b>{{ number_format($avgRating, 1, ',', '.') }}</b><span>Rating rata-rata</span></div>
    <div class="card stat"><b>{{ $totalFavorites }}</b><span>Favorit</span></div>
</div>

<div class="grid-2" style="align-items:start">
    <div class="card">
        <h2>Keputusan terakhir</h2>
        @forelse ($recentDecisions as $d)
            <div class="row">
                <div class="thumb">{{ strtoupper(substr($d->food->nama, 0, 1)) }}</div>
                <div class="grow">
                    <b>{{ $d->food->nama }}</b>
                    <small>{{ $d->created_at->translatedFormat('d M, H:i') }} · {{ $d->match_score }}% cocok</small>
                </div>
                @if ($d->rating)
                    @include('partials.stars', ['value' => $d->rating->rating])
                @else
                    <a href="{{ route('ratings.create', $d) }}" class="btn btn-sm">Beri penilaian</a>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada keputusan. Coba klik "Bantu Aku Memilih".</p>
        @endforelse
    </div>

    <div>
        <div class="card">
            <h2>Pengeluaran 7 hari</h2>
            <b style="font-size:22px">{{ $rp($weekSpend) }}</b>
            <div class="bars" role="img" aria-label="Diagram pengeluaran 7 hari terakhir">
                @foreach ($week as $w)
                    <div class="col">
                        <div class="bar {{ $w['total'] ? '' : 'zero' }}" style="height:{{ $w['total'] ? max(6, round($w['total'] / $max * 100)) : 3 }}%" title="{{ $rp($w['total']) }}"></div>
                        <small>{{ $w['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($pending->isNotEmpty())
        <div class="card" style="margin-top:20px">
            <h2>Menunggu penilaian</h2>
            @foreach ($pending as $d)
                <div class="row">
                    <div class="grow"><b>{{ $d->food->nama }}</b><small>{{ $d->created_at->diffForHumans() }}</small></div>
                    <a href="{{ route('ratings.create', $d) }}" class="btn btn-sm btn-primary">Beri penilaian</a>
                </div>
            @endforeach
        </div>
        @endif

        @if ($stale->isNotEmpty())
        <div class="card" style="margin-top:20px">
            <h2>Lama tidak dipilih</h2>
            @foreach ($stale as $x)
                <div class="row">
                    <div class="grow"><b>{{ $x['food']->nama }}</b>
                        <small>{{ $x['last'] ? 'Terakhir '.$x['last']->diffForHumans() : 'Belum pernah dipilih' }}</small></div>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection