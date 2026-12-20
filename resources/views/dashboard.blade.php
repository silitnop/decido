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

    /* Hari di grafik bisa diklik */
    .bars a.col{text-decoration:none;color:inherit;cursor:pointer;border-radius:8px}
    .bars a.col:hover .bar{background:#1F4F43}
    .bars a.col:hover .bar.zero{background:#B9B3A4}
    .bars a.col:hover small{color:#1F4F43;font-weight:600}
    .bars a.col:focus-visible{outline:2px solid #2F6B5D;outline-offset:2px}

    /* Baris makanan yang bisa diklik */
    .row-link{display:flex;align-items:center;gap:16px;flex:1;min-width:0;color:inherit;text-decoration:none}
    .row-link:hover b{text-decoration:underline}
    .row-link:focus-visible{outline:2px solid #2F6B5D;outline-offset:2px;border-radius:10px}

    .meter{height:8px;border-radius:999px;background:#E8E4D8;overflow:hidden;margin-top:6px}
    .meter i{display:block;height:100%;background:#2F6B5D;border-radius:999px}
</style>
@endpush

@section('content')
@php
    $rp  = fn ($n) => 'Rp'.number_format($n, 0, ',', '.');
    $max = max(1, $week->max('total'));
    $topMax = max(1, $topFoods->max('count') ?? 1);
@endphp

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
    {{-- Kolom kiri --}}
    <div>
        <div class="card">
            <h2>Keputusan terakhir</h2>
            @forelse ($recentDecisions as $d)
                <div class="row">
                    <a class="row-link"
                       href="{{ route('calendar.index', ['month' => $d->created_at->format('Y-m'), 'date' => $d->created_at->toDateString()]) }}"
                       aria-label="Lihat {{ $d->food->nama }} di kalender, {{ $d->created_at->translatedFormat('j F') }}">
                        <div class="thumb">{{ strtoupper(substr($d->food->nama, 0, 1)) }}</div>
                        <div class="grow">
                            <b>{{ $d->food->nama }}</b>
                            <small>{{ $d->created_at->translatedFormat('d M, H:i') }} · {{ $d->match_score !== null ? $d->match_score.'% cocok' : 'Tanya AI' }}</small>
                        </div>
                    </a>
                    @if ($d->rating)
                        @include('partials.stars', ['value' => $d->rating->rating])
                    @else
                        <a href="{{ route('ratings.create', $d) }}" class="btn btn-sm btn-primary">Beri penilaian</a>
                    @endif
                </div>
            @empty
                <p class="muted">Belum ada keputusan. Coba klik "Bantu Aku Memilih".</p>
            @endforelse
        </div>

        @if ($topFoods->isNotEmpty())
        <div class="card" style="margin-top:20px">
            <h2>Paling sering dipilih</h2>
            @foreach ($topFoods as $t)
                <div class="row">
                    <a class="row-link" href="{{ route('foods.edit', $t['food']) }}" aria-label="Ubah {{ $t['food']->nama }}">
                        <div class="thumb">{{ strtoupper(substr($t['food']->nama, 0, 1)) }}</div>
                        <div class="grow">
                            <b>{{ $t['food']->nama }}</b>
                            <div class="meter" role="img" aria-label="Dipilih {{ $t['count'] }} kali"><i style="width:{{ round($t['count'] / $topMax * 100) }}%"></i></div>
                        </div>
                    </a>
                    <b>{{ $t['count'] }}x</b>
                </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Kolom kanan --}}
    <div>
        <div class="card">
            <h2>Pengeluaran 7 hari</h2>
            <b style="font-size:22px">{{ $rp($weekSpend) }}</b>
            <small class="muted" style="display:block;margin-top:2px">Ketuk satu hari untuk melihat rinciannya.</small>
            <div class="bars">
                @foreach ($week as $w)
                    <a class="col"
                       href="{{ route('calendar.index', ['month' => substr($w['date'], 0, 7), 'date' => $w['date']]) }}"
                       title="{{ $w['long'] }}: {{ $rp($w['total']) }}"
                       aria-label="Lihat rincian {{ $w['long'] }}, pengeluaran {{ $rp($w['total']) }}">
                        <div class="bar {{ $w['total'] ? '' : 'zero' }}" style="height:{{ $w['total'] ? max(6, round($w['total'] / $max * 100)) : 3 }}%"></div>
                        <small>{{ $w['label'] }}</small>
                    </a>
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
                    <a class="row-link" href="{{ route('foods.edit', $x['food']) }}" aria-label="Ubah {{ $x['food']->nama }}">
                        <div class="grow"><b>{{ $x['food']->nama }}</b>
                            <small>{{ $x['last'] ? 'Terakhir '.$x['last']->diffForHumans() : 'Belum pernah dipilih' }}</small></div>
                    </a>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection