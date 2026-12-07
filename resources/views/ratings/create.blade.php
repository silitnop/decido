@extends('layouts.app')
@section('title', 'Beri Penilaian')
@section('heading', 'Gimana rasanya?')
@section('subheading', 'Penilaian-mu membantu rekomendasi berikutnya.')

@section('content')
{{-- Variabel: $food, $decision --}}
<div class="card narrow">
    <div class="row" style="border:0;padding-top:0">
        <div class="thumb">{{ strtoupper(substr($food->nama, 0, 1)) }}</div>
        <div><b style="font-size:18px">{{ $food->nama }}</b><small>{{ $food->lokasi }}</small></div>
    </div>

    <form method="POST" action="{{ route('ratings.store') }}">
        @csrf
        <input type="hidden" name="food_id" value="{{ $food->id }}">
        <input type="hidden" name="decision_id" value="{{ $decision->id ?? '' }}">

        <label class="lbl">Rating kamu</label>
        <div class="star-input">
            @for ($i = 5; $i >= 1; $i--)
                <input type="radio" id="s{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating', 4) === $i)>
                <label for="s{{ $i }}" title="{{ $i }} bintang">★</label>
            @endfor
        </div>

        <label class="lbl">Mau pilih ini lagi?</label>
        <div class="chips">
            @foreach (['ya' => 'Ya', 'mungkin' => 'Mungkin', 'tidak' => 'Tidak'] as $v => $l)
                @include('partials.chip', ['name' => 'pilih_lagi', 'value' => $v, 'label' => $l, 'checked' => old('pilih_lagi', 'ya') === $v])
            @endforeach
        </div>

        <label class="lbl">Harganya sepadan?</label>
        <div class="chips">
            @foreach (['1' => 'Ya', '0' => 'Tidak'] as $v => $l)
                @include('partials.chip', ['name' => 'harga_sepadan', 'value' => $v, 'label' => $l, 'checked' => (string) old('harga_sepadan', '1') === (string) $v])
            @endforeach
        </div>

        <label class="lbl" for="feedback">Catatan (opsional)</label>
        <textarea id="feedback" name="feedback" rows="3" class="input" placeholder="Apa yang kamu suka atau kurang suka?">{{ old('feedback') }}</textarea>

        <div style="margin-top:20px"><button class="btn btn-primary">Kirim Penilaian</button></div>
    </form>
</div>
@endsection
