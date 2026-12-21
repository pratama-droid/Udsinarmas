@php($p = $product ?? null)
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Kode / Barcode *</label>
        <input name="kode" value="{{ old('kode', $p->kode ?? ($kode ?? '')) }}" class="form-control" required autofocus placeholder="Scan barcode di sini">
    </div>
    <div class="col-md-8"><label class="form-label">Nama Sparepart *</label>
        <input name="nama" value="{{ old('nama', $p->nama ?? '') }}" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Kategori</label>
        <input name="kategori" value="{{ old('kategori', $p->kategori ?? '') }}" class="form-control" placeholder="Rem, Oli, Kelistrikan…"></div>
    <div class="col-md-4"><label class="form-label">Untuk Motor</label>
        <input name="merek_motor" value="{{ old('merek_motor', $p->merek_motor ?? '') }}" class="form-control" placeholder="Honda Beat, Universal…"></div>
    <div class="col-md-4"><label class="form-label">Lokasi Rak</label>
        <input name="lokasi_rak" value="{{ old('lokasi_rak', $p->lokasi_rak ?? '') }}" class="form-control" placeholder="A1"></div>
    <div class="col-md-3"><label class="form-label">Harga Beli *</label>
        <input type="number" min="0" name="harga_beli" value="{{ old('harga_beli', $p->harga_beli ?? 0) }}" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Harga Jual *</label>
        <input type="number" min="0" name="harga_jual" value="{{ old('harga_jual', $p->harga_jual ?? 0) }}" class="form-control" required></div>
    <div class="col-md-3"><label class="form-label">Stok {{ $p ? '*' : 'Awal' }}</label>
        <input type="number" min="0" name="stok" value="{{ old('stok', $p->stok ?? 0) }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Stok Minimum *</label>
        <input type="number" min="0" name="stok_minimum" value="{{ old('stok_minimum', $p->stok_minimum ?? 5) }}" class="form-control" required></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Simpan</button> <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a></div>
