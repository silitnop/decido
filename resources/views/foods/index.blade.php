@extends('layouts.app')
@section('title', 'Pilihanku')
@section('heading', 'Pilihanku')
@section('subheading', 'Kelola semua makanan yang kamu simpan.')
@section('actions')
    <a href="{{ route('foods.create') }}" class="btn btn-primary">+ Tambah Makanan</a>
@endsection

@section('content')
{{-- Variabel: $foods (pakai withAvg('ratings','rating')->withCount('ratings')) --}}
<label class="lbl" for="search" style="margin-top:0">Cari makanan</label>
<input id="search" class="input" type="search" placeholder="Cari makanan..." style="margin-bottom:20px">

<div class="card" id="food-list">
    @php $pedas = ['Tidak pedas', 'Sedikit', 'Pedas', 'Sangat pedas']; @endphp
    @forelse ($foods as $food)
        <div class="row" data-name="{{ strtolower($food->nama) }}">
            <div class="thumb">{{ strtoupper(substr($food->nama, 0, 1)) }}</div>
            <div class="grow">
                <b>{{ $food->nama }}</b><span class="badge">{{ $pedas[$food->tingkat_pedas] ?? '-' }}</span>
                <small>Rp{{ number_format($food->harga, 0, ',', '.') }} · {{ $food->waktu_menit }} menit</small>
            </div>
            @include('partials.stars', ['value' => $food->ratings_avg_rating])
            <small>({{ $food->ratings_count }})</small>
            <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm">Ubah</a>
            <form method="POST" action="{{ route('foods.destroy', $food) }}" onsubmit="return confirm('Hapus {{ $food->nama }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </div>
    @empty
        <p class="muted">Belum ada makanan. Tambahkan makanan yang biasa kamu makan.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.getElementById('search').addEventListener('input', e => {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('#food-list .row').forEach(r => r.style.display = r.dataset.name.includes(q) ? '' : 'none');
});
</script>
@endpush
