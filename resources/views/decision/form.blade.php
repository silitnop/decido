@extends('layouts.app')
@section('title', 'Makan apa hari ini?')
@section('heading', 'Makan apa hari ini?')
@section('subheading', 'Atur preferensimu, biar kami carikan yang paling cocok.')

@section('content')
<div class="card narrow">
    <form method="POST" action="{{ route('decision.search') }}">
        @csrf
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
@endsection
