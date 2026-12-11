@extends('layouts.app')
@section('title', 'Makan apa hari ini?')
@section('heading', 'Makan apa hari ini?')
@section('subheading', 'Atur preferensimu, biar kami carikan yang paling cocok.')

@section('content')
@php
    $groups = [
        ['name' => 'budget', 'title' => 'Budget', 'default' => '20000',
         'opts' => ['15000' => '≤ Rp15.000', '20000' => '≤ Rp20.000', '30000' => '≤ Rp30.000', '0' => 'Bebas']],
        ['name' => 'pedas', 'title' => 'Rasa pedas', 'default' => 'bebas',
         'opts' => ['ya' => 'Ya', 'tidak' => 'Tidak', 'bebas' => 'Bebas']],
        ['name' => 'waktu', 'title' => 'Waktu', 'default' => '15',
         'opts' => ['15' => '≤ 15 menit', '30' => '≤ 30 menit', '0' => 'Bebas']],
        ['name' => 'mood', 'title' => 'Mood', 'default' => 'lapar',
         'opts' => ['lapar' => 'Lapar', 'biasa' => 'Biasa', 'ngemil' => 'Ngemil']],
    ];
@endphp

<div class="grid-2" style="align-items:start">
    <div class="card">
        <form method="POST" action="{{ route('decision.search') }}" id="cond-form">
            @csrf
            @foreach ($groups as $g)
                <label class="lbl" @if ($loop->first) style="margin-top:0" @endif>{{ $g['title'] }}</label>
                <div class="chips">
                    @foreach ($g['opts'] as $v => $l)
                        @include('partials.chip', ['name' => $g['name'], 'value' => $v, 'label' => $l, 'checked' => (string) old($g['name'], $g['default']) === (string) $v])
                    @endforeach
                </div>
            @endforeach
            <div style="margin-top:24px"><button class="btn btn-primary">Cari Rekomendasi</button></div>
        </form>
    </div>

    <div>
        <div class="card">
            <h2>Pratinjau</h2>
            <p style="margin:10px 0 4px"><b id="pv-count" style="font-size:28px">0</b>
                <span class="muted"> dari {{ $foods->count() }} makanan cocok</span></p>
            <p id="pv-warn" class="muted" style="margin-top:10px;color:#9A3B2E;display:none">
                Belum ada yang cocok. Longgarkan budget atau waktu, atau tambah makanan di Pilihanku.</p>
        </div>

        @if ($last)
        <div class="card" style="margin-top:20px">
            <h2>Kondisi terakhir</h2>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin:12px 0">
                <span class="badge">{{ $last->budget ? 'Rp'.number_format($last->budget, 0, ',', '.') : 'Budget bebas' }}</span>
                <span class="badge">Pedas: {{ ucfirst($last->pedas) }}</span>
                <span class="badge">{{ $last->waktu ? $last->waktu.' menit' : 'Waktu bebas' }}</span>
                <span class="badge">{{ ucfirst($last->mood) }}</span>
            </div>
            <button type="button" class="btn btn-sm" id="use-last"
                data-budget="{{ $last->budget }}" data-pedas="{{ $last->pedas }}"
                data-waktu="{{ $last->waktu }}" data-mood="{{ $last->mood }}">Pakai lagi</button>
        </div>
         @endif
    </div>
</div>

<div class="grid-2" style="margin-top:20px;align-items:start;grid-template-columns:1fr 1fr">
    <div class="card">
        <h2>Cocok <span class="badge" id="ok-count">0</span></h2>
        <div id="ok-list"></div>
    </div>
    <div class="card">
        <h2>Tersingkir <span class="badge" id="out-count">0</span></h2>
        <div id="out-list"></div>
    </div>
</div>
@endsection


@push('scripts')
<script>
const foods = @json($foods);
const val = n => (document.querySelector(`input[name="${n}"]:checked`) || {}).value;
const rp  = n => 'Rp' + Number(n).toLocaleString('id-ID');
const esc = s => String(s).replace(/[&<>"']/g, c =>
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function row(f, note, muted) {
    return `<div class="row"${muted ? ' style="opacity:.75"' : ''}>
        <div class="thumb" style="width:40px;height:40px;font-size:14px">${esc(f.nama.charAt(0).toUpperCase())}</div>
        <div class="grow"><b>${esc(f.nama)}</b><small>${note}</small></div></div>`;
}

function update() {
    const b = Number(val('budget')) || 0, w = Number(val('waktu')) || 0, p = val('pedas');
    const ok = [], out = [];

    foods.forEach(f => {
        const why = [];
        if (b && f.harga > b) why.push('melebihi budget');
        if (w && f.waktu_menit > w) why.push('melebihi waktu');
        if (p === 'tidak' && Number(f.tingkat_pedas) > 0) why.push('terlalu pedas');
        if (p === 'ya' && Number(f.tingkat_pedas) === 0) why.push('tidak pedas');
        why.length ? out.push({ f, why }) : ok.push(f);
    });

    document.getElementById('pv-count').textContent = ok.length;
    document.getElementById('pv-warn').style.display = ok.length ? 'none' : 'block';
    document.getElementById('ok-count').textContent = ok.length;
    document.getElementById('out-count').textContent = out.length;

    document.getElementById('ok-list').innerHTML = ok.length
        ? ok.map(f => row(f, `${rp(f.harga)} · ${f.waktu_menit} menit`, false)).join('')
        : '<p class="muted" style="margin-top:8px">Belum ada yang cocok.</p>';

    document.getElementById('out-list').innerHTML = out.length
        ? out.map(o => row(o.f, o.why.join(', '), true)).join('')
        : '<p class="muted" style="margin-top:8px">Semua makanan lolos.</p>';
}

document.querySelectorAll('#cond-form input[type=radio]').forEach(r => r.addEventListener('change', update));

const useLast = document.getElementById('use-last');
if (useLast) useLast.addEventListener('click', () => {
    ['budget', 'pedas', 'waktu', 'mood'].forEach(n => {
        const el = document.querySelector(`input[name="${n}"][value="${useLast.dataset[n] || '0'}"]`);
        if (el) el.checked = true;
    });
    update();
});

update();
</script>
@endpush