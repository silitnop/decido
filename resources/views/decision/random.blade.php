@extends('layouts.app')
@section('title', 'Decide For Me')
@section('heading', 'Decide For Me')
@section('subheading', 'Belum yakin? Biar kami yang memilihkan.')

@section('content')
{{-- Variabel: $next = URL hasil pilihan acak (route('decision.random.result')) --}}
<div class="dark-card">
    <div class="ring" aria-hidden="true">⚄</div>
    <h2 style="font-size:24px;color:#fff">Memilih...</h2>
    <p id="count" style="font-size:18px;color:#B9CBC5">3 ... 2 ... 1</p>
    <span class="pill" style="background:var(--green-2);color:#fff;display:inline-block">Mencari opsi terbaik untukmu</span>
</div>
@endsection

@push('scripts')
<script>
let n = 3; const el = document.getElementById('count');
const t = setInterval(() => {
    n--;
    if (n <= 0) { clearInterval(t); window.location = @json($next); return; }
    el.textContent = [3, 2, 1].filter(x => x <= n).join(' ... ');
}, 1000);
</script>
@endpush
