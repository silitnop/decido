@extends('layouts.app')
@section('title', 'Kalender')
@section('heading', 'Kalender makan')
@section('subheading', 'Lihat apa yang kamu makan tiap hari dan berapa pengeluarannya.')

@push('styles')
<style>
    .cal-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:12px}
    .cal-head h2{margin:0}
    .cal-nav{display:flex;gap:8px}
    .cal{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}
    .cal .dow{text-align:center;font-size:12px;font-weight:600;color:var(--muted);padding:6px 0}
    .cal .day{min-height:78px;border:1px solid var(--line);border-radius:12px;padding:8px;text-decoration:none;color:inherit;display:flex;flex-direction:column;justify-content:space-between;background:#fff}
    .cal .day.empty{border:0;background:none}
    .cal a.day:hover{border-color:var(--teal)}
    .cal .day.has{background:var(--sage)}
    .cal .day.sel{outline:2px solid var(--teal);outline-offset:1px}
    .cal .n{font-weight:700;font-size:14px}
    .cal .day.today .n{display:inline-grid;place-items:center;width:26px;height:26px;border-radius:50%;background:var(--teal);color:#fff}
    .cal .amt{font-size:12px;font-weight:600;color:var(--teal-dark)}
    .total-row{display:flex;justify-content:space-between;padding-top:14px;margin-top:6px;border-top:2px solid var(--line);font-size:17px}
    @media(max-width:600px){.cal .day{min-height:56px;padding:5px}.cal .amt{font-size:10px}}
</style>
@endpush

@section('content')
@php $rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'); @endphp

<div class="stats">
    <div class="card stat"><b>{{ $rp($monthTotal) }}</b><span>Pengeluaran {{ $month->translatedFormat('F') }}</span></div>
    <div class="card stat"><b>{{ $monthCount }}</b><span>Kali makan dicatat</span></div>
    <div class="card stat"><b>{{ $activeDays ? $rp(round($monthTotal / $activeDays)) : 'Rp0' }}</b><span>Rata-rata per hari makan</span></div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="cal-head">
            <h2>{{ $month->translatedFormat('F Y') }}</h2>
            <div class="cal-nav">
                <a href="{{ route('calendar.index', ['month' => $prev]) }}" class="btn btn-sm" aria-label="Bulan sebelumnya">‹</a>
                <a href="{{ route('calendar.index') }}" class="btn btn-sm">Hari ini</a>
                <a href="{{ route('calendar.index', ['month' => $next]) }}" class="btn btn-sm" aria-label="Bulan berikutnya">›</a>
            </div>
        </div>

        <div class="cal">
            @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                <div class="dow">{{ $d }}</div>
            @endforeach

            @for ($i = 0; $i < $offset; $i++) <div class="day empty"></div> @endfor

            @for ($i = 1; $i <= $daysInMonth; $i++)
                @php
                    $date = $month->copy()->day($i);
                    $key  = $date->toDateString();
                    $info = $days->get($key);
                @endphp
                <a href="{{ route('calendar.index', ['month' => $month->format('Y-m'), 'date' => $key]) }}"
                   class="day {{ $info ? 'has' : '' }} {{ $date->isToday() ? 'today' : '' }} {{ $key === $selected->toDateString() ? 'sel' : '' }}"
                   aria-label="{{ $date->translatedFormat('j F') }}{{ $info ? ', '.$info['count'].' makan, '.$rp($info['total']) : ', belum ada catatan' }}">
                    <span class="n">{{ $i }}</span>
                    @if ($info)
                        <span class="amt">{{ number_format($info['total'] / 1000, 0, ',', '.') }}rb</span>
                    @endif
                </a>
            @endfor
        </div>
    </div>

    <div class="card">
        <h2>{{ $selected->translatedFormat('l, j F Y') }}</h2>

        @forelse ($selectedMeals as $m)
            <div class="row">
                <div class="thumb" style="width:44px;height:44px;font-size:16px">{{ strtoupper(substr($m->food->nama, 0, 1)) }}</div>
                <div class="grow">
                    <b>{{ $m->food->nama }}</b>
                    <small>{{ $m->created_at->format('H:i') }}{{ $m->rating ? ' · sudah dinilai' : '' }}</small>
                </div>
                <b>{{ $rp($m->price) }}</b>
            </div>
        @empty
            <p class="muted" style="margin-top:12px">Belum ada makanan tercatat di hari ini.
                <a href="{{ route('decision.form') }}" style="text-decoration:underline">Cari rekomendasi</a>.</p>
        @endforelse

        @if ($selectedMeals->isNotEmpty())
            <div class="total-row"><span>Total hari ini</span><b>{{ $rp($selectedTotal) }}</b></div>
        @endif
    </div>
</div>
@endsection