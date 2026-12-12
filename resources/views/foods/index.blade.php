
@extends('layouts.app')

@section('title', 'Pilihanku')
@section('heading', 'Pilihanku')
@section('subheading', 'Kelola semua makanan yang kamu simpan.')

@section('actions')
    <a href="{{ route('foods.templates') }}" class="btn">Pilih dari Template</a>
    <a href="{{ route('foods.create') }}" class="btn btn-primary">+ Tambah Makanan</a>
@endsection

@section('content')
<label class="lbl" for="search" style="margin-top:0">Cari makanan</label>
<input id="search" class="input" type="search"
       placeholder="Cari makanan..." style="margin-bottom:20px">

<div class="card" id="food-list">
    @php
        $pedas = ['Tidak pedas', 'Sedikit', 'Pedas', 'Sangat pedas'];
    @endphp

    @forelse ($foods as $food)
        <div class="food-item" data-name="{{ strtolower($food->nama) }}">

            <div class="thumb">
                {{ strtoupper(substr($food->nama, 0, 1)) }}
            </div>

            <div class="food-main">
                <div class="food-info">
                    <b>{{ $food->nama }}</b>
                    <span class="badge">
                        {{ $pedas[$food->tingkat_pedas] ?? '-' }}
                    </span>
                    <small>
                        Rp{{ number_format($food->harga, 0, ',', '.') }}
                        · {{ $food->waktu_menit }} menit
                    </small>
                </div>

                @php $isFav = in_array($food->id, $favIds); @endphp

                <form method="POST"
                      action="{{ route('favorites.toggle', $food) }}"
                      class="food-favorite">
                    @csrf
                    <button class="fav-btn {{ $isFav ? 'on' : '' }}"
                            type="submit"
                            aria-pressed="{{ $isFav ? 'true' : 'false' }}">
                        {{ $isFav ? '♥' : '♡' }}
                    </button>
                </form>
            </div>

            <div class="food-bottom">
                <div class="food-rating">
                    @include('partials.stars', ['value' => $food->ratings_avg_rating])
                    <small>({{ $food->ratings_count }})</small>
                </div>

                <div class="food-actions">
                    <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm">
                        Ubah
                    </a>

                    <form method="POST"
                          action="{{ route('foods.destroy', $food) }}"
                          onsubmit="return confirm('Hapus {{ $food->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

        </div>
    @empty
        <p class="muted">
            Belum ada makanan. Tambahkan makanan yang biasa kamu makan.
        </p>
    @endforelse
</div>
@endsection

@push('styles')
<style>
    .fav-btn {
        background: none;
        border: 0;
        padding: 4px 6px;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        color: #8A8F87;
    }

    .fav-btn:hover,
    .fav-btn.on {
        color: #C0392B;
    }
</style>
@endpush

@push('scripts')
<script>
document.getElementById('search').addEventListener('input', e => {
    const q = e.target.value.toLowerCase();

    document.querySelectorAll('#food-list .food-item').forEach(r => {
        r.style.display = r.dataset.name.includes(q) ? '' : 'none';
    });
});
</script>
@endpush
