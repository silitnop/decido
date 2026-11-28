@extends('layouts.app')
@section('title', 'Riwayat')
@section('heading', 'Riwayat')
@section('subheading', 'Semua keputusan yang pernah kamu buat.')

@section('content')
<div class="card">
    @forelse ($decisions as $d)
        <div class="row">
            <div class="thumb">{{ strtoupper(substr($d->food->nama, 0, 1)) }}</div>
            <div class="grow">
                <b>{{ $d->food->nama }}</b>
                <small>{{ $d->created_at->translatedFormat('d M Y, H:i') }} · {{ $d->match_score }}% cocok{{ $d->via_random ? ' · lewat Decide For Me' : '' }}</small>
            </div>
            @if ($d->rating)
                @include('partials.stars', ['value' => $d->rating->rating])
            @else
                <a href="{{ route('ratings.create', $d) }}" class="btn btn-sm btn-primary">Beri feedback</a>
            @endif
        </div>
    @empty
        <p class="muted">Belum ada riwayat. Coba <a href="{{ route('decision.form') }}" style="text-decoration:underline">cari rekomendasi</a> dulu.</p>
    @endforelse
</div>
@endsection