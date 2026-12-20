@extends('layouts.app')
@section('title', 'Riwayat')
@section('heading', 'Riwayat')
@section('subheading', 'Semua keputusan yang pernah kamu buat.')

@section('content')
@php
    $rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.');
    $tabs = ['semua' => 'Semua', 'belum' => 'Belum dinilai', 'random' => 'Lewat Decide For Me'];
@endphp

<div class="stats">
    <div class="card stat"><b>{{ $stats['total'] }}</b><span>Keputusan dibuat</span></div>
    <div class="card stat"><b>{{ number_format($stats['avg'], 1, ',', '.') }}</b><span>Rating rata-rata</span></div>
    <div class="card stat"><b>{{ $rp($stats['spend']) }}</b><span>Total pengeluaran</span></div>
    <div class="card stat"><b style="font-size:18px">{{ $stats['top'] }}</b><span>Paling sering dipilih</span></div>
</div>

<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('history.index', ['filter' => $key]) }}"
           class="btn btn-sm {{ $filter === $key ? 'btn-primary' : '' }}">{{ $label }}</a>
    @endforeach
</div>

@forelse ($groups as $date => $items)
    @php
        $d0 = \Carbon\Carbon::parse($date);
        $label = $d0->isToday() ? 'Hari ini' : ($d0->isYesterday() ? 'Kemarin' : $d0->translatedFormat('l, d M Y'));
        $dayTotal = $items->sum(fn ($d) => $d->harga ?? $d->food->harga ?? 0);
    @endphp
    <div style="display:flex;justify-content:space-between;align-items:baseline;margin:20px 0 8px">
        <h2 style="margin:0;font-size:16px">{{ $label }}</h2>
        <small class="muted">{{ $items->count() }} makan · {{ $rp($dayTotal) }}</small>
    </div>

    <div class="card">
        @foreach ($items as $d)
            <div class="row">
                <div class="thumb">{{ strtoupper(substr($d->food->nama, 0, 1)) }}</div>
                <div class="grow">
                    <b>{{ $d->food->nama }}</b>
                    @if ($d->via_random) <span class="badge">Decide For Me</span> @endif
                    @if ($d->mood === 'ai') <span class="badge">Tanya AI</span> @endif
                    <small>{{ $d->created_at->format('H:i') }}{{ $d->match_score !== null ? ' · '.$d->match_score.'% cocok' : '' }} · {{ $rp($d->harga ?? $d->food->harga) }}</small>
                    @if ($d->rating && $d->rating->feedback)
                        <small style="font-style:italic">“{{ \Illuminate\Support\Str::limit($d->rating->feedback, 70) }}”</small>
                    @endif
                </div>
                @if ($d->rating)
                    <div style="text-align:right">
                        @include('partials.stars', ['value' => $d->rating->rating])
                        <small style="display:block">Mau lagi: {{ ucfirst($d->rating->pilih_lagi) }}</small>
                    </div>
                @else
                    <a href="{{ route('ratings.create', $d) }}" class="btn btn-sm btn-primary">Beri penilaian</a>
                @endif
            </div>
        @endforeach
    </div>
@empty
    <div class="card">
        <p class="muted">
            @if ($filter === 'semua')
                Belum ada riwayat. Coba <a href="{{ route('decision.form') }}" style="text-decoration:underline">cari rekomendasi</a> dulu.
            @else
                Tidak ada data untuk filter ini.
            @endif
        </p>
    </div>
@endforelse
@endsection