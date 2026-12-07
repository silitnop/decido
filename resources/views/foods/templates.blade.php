@extends('layouts.app')
@section('title', 'Pilih dari template')
@section('heading', 'Pilih makanan dari template')
@section('subheading', 'Centang yang sering kamu makan, sesuaikan harganya, lalu simpan. Semua bisa diubah lagi nanti.')

@section('content')
@php $pedas = ['Tidak pedas', 'Sedikit', 'Pedas', 'Sangat pedas']; @endphp
<form method="POST" action="{{ route('foods.templates.store') }}">
    @csrf
    <div class="card">
        @foreach ($templates as $t)
            @php $has = in_array(mb_strtolower($t->name), $owned); @endphp
            <div class="row">
                <input type="checkbox" id="t{{ $t->id }}" name="ids[]" value="{{ $t->id }}"
                       style="width:20px;height:20px;flex:none"
                       @checked(in_array($t->id, old('ids', []))) @disabled($has)>
                <label for="t{{ $t->id }}" class="grow" style="cursor:pointer">
                    <b>{{ $t->name }}</b> <span class="badge">{{ $pedas[$t->spicy_level] ?? '-' }}</span>
                    <small>{{ $t->prep_time }} menit{{ $has ? ' · sudah ada di Pilihanku' : '' }}</small>
                </label>
                <span class="muted">Rp</span>
                <input type="number" name="price[{{ $t->id }}]" class="input" style="width:130px"
                       aria-label="Harga {{ $t->name }}" step="500" min="0"
                       value="{{ old('price.'.$t->id, $t->avg_price) }}" @disabled($has)>
            </div>
        @endforeach
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px">
        <a href="{{ route('foods.create') }}" style="text-decoration:underline;color:var(--teal-dark)">Lewati, isi manual</a>
        <button type="submit" class="btn btn-primary">Tambahkan ke Pilihanku</button>
    </div>
</form>
@endsection