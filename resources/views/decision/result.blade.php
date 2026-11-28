@extends('layouts.app')
@section('title', 'Rekomendasi')
@section('heading', 'Rekomendasi terbaik untukmu')
@section('subheading', 'Berdasarkan budget, rasa, waktu, dan mood-mu.')

@section('content')
{{-- Variabel dari controller:
     $best      : model Food + ->score (angka) + ->reasons (array string)
     $others    : collection Food + ->score + ->note
     $excluded  : array string alasan tersingkir
     $decision  : model Decision (untuk tombol "Pilih Ini") --}}
<div class="grid-2">
    <div class="card">
        <div style="display:flex;gap:20px;align-items:flex-start">
            <div class="thumb lg">{{ strtoupper(substr($best->nama, 0, 1)) }}</div>
            <div style="flex:1">
                <h1 style="font-size:26px">{{ $best->nama }}</h1>
                <small class="muted">Rp{{ number_format($best->harga, 0, ',', '.') }} · {{ $best->waktu_menit }} menit{{ $best->lokasi ? ' · '.$best->lokasi : '' }}</small><br>
                @include('partials.stars', ['value' => $best->ratings_avg_rating ?? 0])
            </div>
            <span class="pill">{{ $best->score }}% cocok</span>
        </div>

        <h2 style="margin-top:28px">Kenapa pilihan ini?</h2>
        <ul class="reasons">
            @foreach ($best->reasons as $r) <li>{{ $r }}</li> @endforeach
        </ul>

        <div style="display:flex;gap:12px">
            <form method="POST" action="{{ route('decision.choose', $decision) }}">
                @csrf <button class="btn btn-primary">Pilih Ini</button>
            </form>
            <a href="{{ route('decision.random') }}" class="btn">Lihat Opsi Lain</a>
        </div>
    </div>

    <div>
        <div class="card">
            <h2>Opsi lain</h2>
            @foreach ($others as $o)
                <div class="row">
                    <div class="thumb" style="width:44px;height:44px;font-size:16px">{{ strtoupper(substr($o->nama, 0, 1)) }}</div>
                    <div class="grow"><b>{{ $o->nama }}</b><small>{{ $o->note }}</small></div>
                    <b style="color:var(--teal-dark)">{{ $o->score }}%</b>
                </div>
            @endforeach
        </div>

        @if (! empty($excluded))
        <div class="note">
            <b>Tersingkir</b>
            @foreach ($excluded as $e) <div class="muted">{{ $e }}</div> @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
