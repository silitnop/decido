@extends('layouts.app')
@section('title', 'Tanya AI')
@section('heading', 'Tanya AI')
@section('subheading', 'Ceritakan kondisimu, AI memilihkan dari makanan yang sudah kamu simpan.')

@section('content')
@php $rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.'); @endphp

<div class="grid-2" style="align-items:start">
    <div class="card">
        <form method="POST" action="{{ route('ai.ask') }}">
            @csrf
            <label class="lbl" for="pesan" style="margin-top:0">Lagi pengen apa?</label>
            <textarea id="pesan" name="pesan" rows="4" maxlength="300" required
                placeholder="Contoh: lagi capek habis kuliah, pengen yang berkuah dan hangat, jangan pedas"
                style="width:100%;padding:12px;border:1px solid #D5D0C3;border-radius:12px;font:inherit">{{ old('pesan') }}</textarea>
            @error('pesan') <p style="color:#9A3B2E;margin-top:6px">{{ $message }}</p> @enderror

            <div style="display:flex;gap:12px;margin-top:14px">
                <div style="flex:1">
                    <label class="lbl" for="budget">Budget maksimal (opsional)</label>
                    <input id="budget" type="number" name="budget" min="0" step="1000" value="{{ old('budget') }}" placeholder="20000"
                        style="width:100%;padding:10px;border:1px solid #D5D0C3;border-radius:12px;font:inherit">
                </div>
                <div style="flex:1">
                    <label class="lbl" for="waktu">Waktu maksimal, menit (opsional)</label>
                    <input id="waktu" type="number" name="waktu" min="0" value="{{ old('waktu') }}" placeholder="15"
                        style="width:100%;padding:10px;border:1px solid #D5D0C3;border-radius:12px;font:inherit">
                </div>
            </div>

            <div style="margin-top:20px"><button class="btn btn-primary">Tanya AI</button></div>
            <p class="muted" style="margin-top:12px;font-size:13px">
                Budget dan waktu disaring oleh sistem sebelum AI memilih, jadi batas ini pasti dipatuhi.
            </p>
        </form>
    </div>

    <div>
        @if ($result && $result['ok'])
            <div class="card">
                <h2>Pilihan AI <span class="badge">AI</span></h2>
                @if ($result['ringkasan'])
                    <p class="muted" style="margin:8px 0 12px">{{ $result['ringkasan'] }}</p>
                @endif
                @foreach ($result['picks'] as $p)
                    <div class="row">
                        <div class="thumb">{{ strtoupper(substr($p['food']->nama, 0, 1)) }}</div>
                        <div class="grow">
                            <b>{{ $loop->first ? '★ ' : '' }}{{ $p['food']->nama }}</b>
                            <small>{{ $rp($p['food']->harga) }} · {{ $p['food']->waktu_menit }} menit</small>
                            <small style="font-style:italic">{{ $p['alasan'] }}</small>
                        </div>
                        <form method="POST" action="{{ route('ai.choose', $p['food']) }}">
                            @csrf
                            <input type="hidden" name="pesan" value="{{ request('pesan') }}">
                            <input type="hidden" name="alasan" value="{{ $p['alasan'] }}">
                            <input type="hidden" name="budget" value="{{ request('budget') }}">
                            <input type="hidden" name="waktu" value="{{ request('waktu') }}">
                            <button class="btn btn-sm {{ $loop->first ? 'btn-primary' : '' }}">Pilih Ini</button>
                        </form>
                    </div>
                @endforeach
                @if ($result['tersaring'])
                    <p class="muted" style="margin-top:12px">{{ $result['tersaring'] }} makanan lain tersingkir karena melebihi budget atau waktu.</p>
                @endif
            </div>
        @elseif ($result)
            <div class="card">
                <h2>AI belum bisa membantu</h2>
                <p class="muted" style="margin:8px 0 14px">{{ $result['error'] }}</p>
                <a href="{{ route('decision.form') }}" class="btn btn-primary">Pakai Match Score</a>
            </div>
        @else
            <div class="card">
                <h2>Beda dengan Match Score</h2>
                <p class="muted" style="margin-top:8px;line-height:1.6">
                    Match Score memakai rumus dan pilihan chip. Tanya AI membaca kalimat bebasmu,
                    lalu memilih dari makanan yang kamu simpan beserta rating dan riwayatnya.
                    Kalau AI sedang tidak tersedia, Match Score tetap bisa dipakai.
                </p>
                <a href="{{ route('decision.form') }}" class="btn btn-sm" style="margin-top:12px">Pakai Match Score</a>
            </div>
        @endif
    </div>
</div>
@endsection