{{-- pakai: @include('partials.chip', ['name'=>'budget','value'=>20000,'label'=>'≤ Rp20.000','checked'=>true]) --}}
<label class="chip">
    <input type="radio" name="{{ $name }}" value="{{ $value }}" @checked($checked ?? false)>
    <span>{{ $label }}</span>
</label>
