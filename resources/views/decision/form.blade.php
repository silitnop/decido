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
            <div id="pv-list" class="muted" style="line-height:1.6"></div>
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
@endsection


@push('scripts')
<script>
const foods = @json($foods);
const val = n => (document.querySelector(`input[name="${n}"]:checked`) || {}).value;

function update() {
    const b = Number(val('budget')) || 0, w = Number(val('waktu')) || 0, p = val('pedas');
    const ok = foods.filter(f =>
        (!b || f.harga <= b)
        && (!w || f.waktu_menit <= w)
        && !(p === 'tidak' && Number(f.tingkat_pedas) > 0)
        && !(p === 'ya' && Number(f.tingkat_pedas) === 0));

    document.getElementById('pv-count').textContent = ok.length;
    const names = ok.slice(0, 4).map(f => f.nama).join(', ');
    document.getElementById('pv-list').textContent =
        names + (ok.length > 4 ? ' dan ' + (ok.length - 4) + ' lainnya' : '');
    document.getElementById('pv-warn').style.display = ok.length ? 'none' : 'block';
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