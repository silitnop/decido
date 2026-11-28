@extends('layouts.app')
@section('title', 'Ubah makanan')
@section('heading', 'Ubah makanan')
@section('subheading', 'Perbarui data makanan yang kamu simpan.')

@section('content')
<div class="card narrow">
    @include('foods._form', ['food' => $food, 'action' => route('foods.update', $food), 'method' => 'PUT'])
</div>
@endsection
