@extends('layouts.app')
@section('title', 'Decide For Me')
@section('heading', 'Decide For Me')
@section('subheading', 'Belum yakin? Biar kami yang memilihkan.')

@push('styles')
<style>
    .die{display:inline-block}
    .die.spin{animation:die-spin .6s linear infinite}
    @keyframes die-spin{to{transform:rotate(360deg)}}
    .spin-name{min-height:44px;margin:6px 0 10px;font-size:30px;font-weight:700;color:#fff;transition:color .2s}
    .spin-name.landed{color:#8FC4B4;animation:pop .45s ease-out}
    @keyframes pop{0%{transform:scale(.8)}60%{transform:scale(1.12)}100%{transform:scale(1)}}
    @media (prefers-reduced-motion:reduce){.die.spin,.spin-name.landed{animation:none}}
    .cand{border-radius:12px;padding-left:8px;padding-right:8px;transition:background .15s}
    .cand.on{background:#E3EEE9}
</style>
@endpush

@section('content')
{{-- Variabel: $next, $names, $pick, $decision, $top, $excludedCount --}}
<div class="grid-2">
    <div class="dark-card">
        <div class="ring" aria-hidden="true"><span id="die" class="die spin">⚄</span></div>
        <div id="spin-name" class="spin-name" aria-hidden="true">Memilih...</div>
        <p id="status" aria-live="polite" style="font-size:16px;color:#B9CBC5;margin-bottom:12px">Mengacak dari rekomendasi terbaikmu</p>
        <span class="pill" style="background:var(--green-2);color:#fff;display:inline-block">Mencari opsi terbaik untukmu</span>
        <noscript><p><a href="{{ $next }}" class="btn btn-primary">Lihat hasil</a></p></noscript>
    </div>

    <div>
        <div class="card">
            <h2>Kondisimu</h2>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">
                <span class="badge">Budget: {{ $decision->budget ? 'Rp'.number_format($decision->budget, 0, ',', '.') : 'Bebas' }}</span>
                <span class="badge">Pedas: {{ ucfirst($decision->pedas) }}</span>
                <span class="badge">Waktu: {{ $decision->waktu ? $decision->waktu.' menit' : 'Bebas' }}</span>
                <span class="badge">Mood: {{ ucfirst($decision->mood) }}</span>
            </div>
            @if ($excludedCount)
                <p class="muted" style="margin-top:12px">{{ $excludedCount }} makanan lain tersingkir karena tidak sesuai kondisi ini.</p>
            @endif
        </div>

        <div class="card" style="margin-top:20px">
            <h2>Kandidat terbaik</h2>
            @foreach ($top as $t)
                <div class="row cand" data-name="{{ $t['nama'] }}">
                    <div class="thumb" style="width:40px;height:40px;font-size:14px">{{ strtoupper(substr($t['nama'], 0, 1)) }}</div>
                    <div class="grow"><b>{{ $t['nama'] }}</b></div>
                    <small>{{ $t['score'] }}% cocok</small>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const names = @json($names);
const pick  = @json($pick);
const next  = @json($next);

const nameEl = document.getElementById('spin-name');
const statEl = document.getElementById('status');
const dieEl  = document.getElementById('die');
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const STEPS = reduce ? 0 : 22;   // jumlah pergantian nama
let i = 0;
let idx = Math.floor(Math.random() * Math.max(names.length, 1));

function mark(name) {
    document.querySelectorAll('.cand').forEach(el => el.classList.toggle('on', el.dataset.name === name));
}

function finish() {
    dieEl.classList.remove('spin');
    nameEl.textContent = pick;
    mark(pick);
    nameEl.classList.add('landed');
    statEl.textContent = 'Pilihanmu: ' + pick;
    setTimeout(() => { window.location = next; }, 1300);
}

function tick() {
    if (i >= STEPS) return finish();
    idx = (idx + 1) % names.length;
    nameEl.textContent = names[idx];
    mark(names[idx]);
    i++;
    // jeda makin lama: 60 ms di awal, sekitar 440 ms di akhir
    setTimeout(tick, 60 + Math.pow(i / STEPS, 3) * 380);
}

tick();
</script>
@endpush