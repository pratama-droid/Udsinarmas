@extends('layouts.app')
@section('title','Input Barang Masuk')
@section('content')
<div class="card" style="max-width:800px"><div class="card-body">
    <div class="d-flex justify-content-between"><h5>Input Barang Masuk</h5><a href="{{ route('stock-in.index') }}">Riwayat</a></div>
    <p class="text-muted small">Scan barcode sparepart, isi jumlah, lalu simpan. Stok akan bertambah otomatis.</p>
    <form method="POST" action="{{ route('stock-in.store') }}" id="f">@csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Scan Kode / Barcode *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                    <input id="kode" name="kode" value="{{ old('kode') }}" class="form-control form-control-lg" autofocus autocomplete="off" required>
                </div>
                <div id="info" class="form-text mt-2"></div>
            </div>
            <div class="col-md-4"><label class="form-label">Jumlah *</label><input id="qty" type="number" min="1" name="qty" value="{{ old('qty', 1) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Harga Beli / unit *</label><input id="hb" type="number" min="0" name="harga_beli" value="{{ old('harga_beli', 0) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Tanggal *</label><input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Supplier</label><input name="supplier" value="{{ old('supplier') }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Catatan</label><input name="catatan" value="{{ old('catatan') }}" class="form-control"></div>
        </div>
        <button class="btn btn-primary mt-4"><i class="bi bi-box-arrow-in-down"></i> Simpan Barang Masuk</button>
    </form>
</div></div>
@endsection
@push('scripts')
<script>
const kode = document.getElementById('kode'), info = document.getElementById('info');
async function lookup() {
    const c = kode.value.trim(); if (!c) return;
    const r = await fetch(`{{ route('products.find') }}?code=` + encodeURIComponent(c), {headers:{'Accept':'application/json'}});
    if (r.ok) {
        const p = await r.json();
        info.innerHTML = `<span class="text-success"><i class="bi bi-check-circle"></i> <b>${p.nama}</b> — stok saat ini: ${p.stok}</span>`;
        document.getElementById('hb').value = p.harga_beli;
        document.getElementById('qty').focus(); document.getElementById('qty').select();
    } else {
        info.innerHTML = `<span class="text-danger">Kode belum terdaftar.</span> <a href="{{ route('products.create') }}?kode=${encodeURIComponent(c)}">Daftarkan sparepart baru</a>`;
    }
}
// Scanner biasanya mengirim Enter di akhir; cegah submit form dan lakukan lookup
kode.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); lookup(); } });
kode.addEventListener('change', lookup);
</script>
@endpush
