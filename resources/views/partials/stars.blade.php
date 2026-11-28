{{-- pakai: @include('partials.stars', ['value' => 4.2]) --}}
@php $v = (int) round($value ?? 0); @endphp
<span class="stars">{{ str_repeat('★', $v) }}{{ str_repeat('☆', 5 - $v) }}</span>
