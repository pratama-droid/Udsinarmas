@extends('layouts.app')
@section('title','Kasir')
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3"><div class="card-body">
            <label class="form-label fw-semibold">Scan Kode / Barcode Sparepart</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                <input id="scan" class="form-control" placeholder="Scan lalu Enter…" autofocus autocomplete="off">
            </div>
            <div id="msg" class="small mt-2"></div>
            <div class="mt-3 position-relative">
                <input id="cari" class="form-control" placeholder="Atau cari manual berdasarkan nama sparepart…" autocomplete="off">
                <div id="hasil" class="list-group position-absolute w-100 shadow" style="z-index:10"></div>
            </div>
        </div></div>
        <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>Sparepart</th><th class="text-end">Harga</th><th style="width:120px">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
            <tbody id="cart"><tr><td colspan="5" class="text-center text-muted py-4">Keranjang kosong</td></tr></tbody>
        </table></div></div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Total Belanja</div>
            <div class="display-6 fw-bold mb-3" id="total">Rp 0</div>
            <label class="form-label">Uang Bayar</label>
            <input id="bayar" type="number" min="0" class="form-control form-control-lg mb-2">
            <div class="d-flex flex-wrap gap-1 mb-3" id="quick"></div>
            <div class="d-flex justify-content-between mb-3"><span>Kembalian</span><strong id="kembali">Rp 0</strong></div>
            <div id="err" class="text-danger small mb-2"></div>
            <button id="bayarBtn" class="btn btn-success btn-lg w-100"><i class="bi bi-check2-circle"></i> Proses Pembayaran</button>
            <button id="reset" class="btn btn-link text-danger w-100 mt-1">Kosongkan</button>
        </div></div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const rp = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
const $ = id => document.getElementById(id);
let cart = {};   // {id: {id,kode,nama,harga_jual,stok,qty}}

function msg(t, ok = true) { $('msg').className = 'small mt-2 ' + (ok ? 'text-success' : 'text-danger'); $('msg').textContent = t; }

function add(p) {
    if (p.stok <= 0) return msg(`${p.nama}: stok habis`, false);
    const c = cart[p.id] ?? (cart[p.id] = {...p, qty: 0});
    if (c.qty + 1 > p.stok) return msg(`${p.nama}: stok hanya ${p.stok}`, false);
    c.qty++; msg(`+ ${p.nama}`); render();
}

function render() {
    const rows = Object.values(cart);
    $('cart').innerHTML = rows.length ? rows.map(c => `
        <tr><td>${c.nama}<div class="small text-muted">${c.kode} · stok ${c.stok}</div></td>
        <td class="text-end">${rp(c.harga_jual)}</td>
        <td><input type="number" min="1" max="${c.stok}" value="${c.qty}" class="form-control form-control-sm" onchange="setQty(${c.id}, this.value)"></td>
        <td class="text-end">${rp(c.harga_jual * c.qty)}</td>
        <td><button class="btn btn-sm btn-outline-danger" onclick="del(${c.id})"><i class="bi bi-x"></i></button></td></tr>`).join('')
        : '<tr><td colspan="5" class="text-center text-muted py-4">Keranjang kosong</td></tr>';
    const total = rows.reduce((s, c) => s + c.harga_jual * c.qty, 0);
    $('total').textContent = rp(total);
    hitung();
    $('quick').innerHTML = total ? [total, Math.ceil(total/50000)*50000, Math.ceil(total/100000)*100000]
        .filter((v, i, a) => a.indexOf(v) === i)
        .map(v => `<button class="btn btn-sm btn-outline-secondary" onclick="$('bayar').value=${v};hitung()">${rp(v)}</button>`).join('') : '';
}
function total() { return Object.values(cart).reduce((s, c) => s + c.harga_jual * c.qty, 0); }
function hitung() { const k = (+$('bayar').value || 0) - total(); $('kembali').textContent = rp(Math.max(k, 0)); }
function setQty(id, v) { v = Math.max(1, Math.min(+v || 1, cart[id].stok)); cart[id].qty = v; render(); }
function del(id) { delete cart[id]; render(); $('scan').focus(); }

$('bayar').addEventListener('input', hitung);
$('reset').onclick = () => { cart = {}; render(); $('scan').focus(); };

$('scan').addEventListener('keydown', async e => {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    const code = $('scan').value.trim(); if (!code) return;
    const r = await fetch(`{{ route('products.find') }}?code=` + encodeURIComponent(code), {headers:{'Accept':'application/json'}});
    $('scan').value = '';
    r.ok ? add(await r.json()) : msg(`Kode ${code} tidak terdaftar`, false);
});

let t;
$('cari').addEventListener('input', () => {
    clearTimeout(t);
    const q = $('cari').value.trim();
    if (q.length < 2) { $('hasil').innerHTML = ''; return; }
    t = setTimeout(async () => {
        const r = await fetch(`{{ route('products.search') }}?q=` + encodeURIComponent(q), {headers:{'Accept':'application/json'}});
        const list = await r.json();
        $('hasil').innerHTML = list.map(p => `<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between" data-p='${JSON.stringify(p).replace(/'/g, "&#39;")}'>
            <span>${p.nama}</span><span class="text-muted small">stok ${p.stok} · ${rp(p.harga_jual)}</span></button>`).join('');
    }, 250);
});
$('hasil').addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    add(JSON.parse(b.dataset.p)); $('hasil').innerHTML = ''; $('cari').value = ''; $('scan').focus();
});

$('bayarBtn').onclick = async () => {
    $('err').textContent = '';
    const items = Object.values(cart).map(c => ({id: c.id, qty: c.qty}));
    if (!items.length) return $('err').textContent = 'Keranjang masih kosong.';
    const bayar = +$('bayar').value || 0;
    if (bayar < total()) return $('err').textContent = 'Uang bayar kurang.';
    $('bayarBtn').disabled = true;
    const r = await fetch(`{{ route('pos.checkout') }}`, {
        method: 'POST',
        headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body: JSON.stringify({items, bayar})
    });
    const d = await r.json();
    if (r.ok) location.href = d.redirect;
    else { $('err').textContent = d.message || 'Transaksi gagal.'; $('bayarBtn').disabled = false; }
};
</script>
@endpush
