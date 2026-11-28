{{-- Dipakai create & edit. Variabel: $food (boleh null), $action, $method --}}
@php $f = $food ?? null; @endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if (($method ?? 'POST') !== 'POST') @method($method) @endif

    @unless ($f)
    <div class="chips">
        @foreach (['Nasi goreng', 'Mie ayam', 'Ayam geprek', 'Seblak', 'Burger'] as $q)
            <button type="button" class="btn btn-sm" onclick="document.getElementById('nama').value='{{ $q }}'">{{ $q }}</button>
        @endforeach
    </div>
    @endunless

    <label class="lbl" for="nama">Nama makanan</label>
    <input id="nama" name="nama" class="input @error('nama') err @enderror" value="{{ old('nama', $f->nama ?? '') }}" placeholder="Contoh: Ayam Geprek" required>
    @error('nama') <div class="err-text">{{ $message }}</div> @enderror

    <div class="cols">
        <div>
            <label class="lbl" for="harga">Harga (Rp)</label>
            <input id="harga" type="number" name="harga" class="input" value="{{ old('harga', $f->harga ?? '') }}" placeholder="18000" required>
        </div>
        <div>
            <label class="lbl" for="waktu_menit">Estimasi waktu (menit)</label>
            <input id="waktu_menit" type="number" name="waktu_menit" class="input" value="{{ old('waktu_menit', $f->waktu_menit ?? '') }}" placeholder="10" required>
            <div class="hint">Dari dipesan atau mulai dibuat sampai siap dimakan.</div>
        </div>
    </div>

    <label class="lbl">Jenis hidangan</label>
    <div class="chips">
        @foreach (['berat' => 'Makanan berat', 'ringan' => 'Ringan', 'camilan' => 'Camilan'] as $v => $l)
            @include('partials.chip', ['name' => 'jenis', 'value' => $v, 'label' => $l, 'checked' => old('jenis', $f->jenis ?? 'berat') === $v])
        @endforeach
    </div>

    <label class="lbl" for="kategori">Kategori</label>
    <input id="kategori" name="kategori" class="input" value="{{ old('kategori', $f->kategori ?? '') }}" placeholder="Contoh: Ayam, Mie, Nasi">

    <label class="lbl">Tingkat kepedasan</label>
    <div class="chips">
        @foreach (['Tidak pedas', 'Sedikit', 'Pedas', 'Sangat pedas'] as $i => $l)
            @include('partials.chip', ['name' => 'tingkat_pedas', 'value' => $i, 'label' => $l, 'checked' => (int) old('tingkat_pedas', $f->tingkat_pedas ?? 0) === $i])
        @endforeach
    </div>

    <label class="lbl" for="lokasi">Lokasi (opsional)</label>
    <input id="lokasi" name="lokasi" class="input" value="{{ old('lokasi', $f->lokasi ?? '') }}" placeholder="Contoh: Warung depan kampus">

    <label class="lbl" for="gambar">Gambar (opsional)</label>
    <input id="gambar" type="file" name="gambar" accept="image/*" class="input">

    <div class="actions">
        @if ($f)
            <button class="btn btn-primary">Simpan perubahan</button>
            <a href="{{ route('foods.index') }}" class="btn">Batal</a>
        @else
            <button class="btn btn-primary" name="after" value="again">Simpan & tambah lagi</button>
            <button class="btn" name="after" value="favorite">Simpan sebagai favorit</button>
        @endif
    </div>
</form>
