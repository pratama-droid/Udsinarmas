@extends('layouts.app')
@section('title','Laporan Stok')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Laporan Stok Sparepart</h4>
    <button onclick="window.print()" class="btn btn-outline-secondary no-print"><i class="bi bi-printer"></i> Cetak</button></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-sm table-striped align-middle">
    <thead><tr><th>Kode</th><th>Nama</th><th>Rak</th><th class="text-end">Stok</th><th class="text-end">Min</th><th class="text-end">H. Beli</th><th class="text-end">Nilai</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($products as $p)
        <tr><td class="small">{{ $p->kode }}</td><td>{{ $p->nama }}</td><td>{{ $p->lokasi_rak }}</td>
            <td class="text-end fw-bold">{{ $p->stok }}</td><td class="text-end">{{ $p->stok_minimum }}</td>
            <td class="text-end">{{ number_format($p->harga_beli,0,',','.') }}</td>
            <td class="text-end">{{ number_format($p->stok*$p->harga_beli,0,',','.') }}</td>
            <td>{{ ucfirst($p->status) }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr class="fw-bold"><td colspan="6" class="text-end">Total Nilai Persediaan</td><td class="text-end">{{ number_format($totalNilai,0,',','.') }}</td><td></td></tr></tfoot>
</table></div></div></div>
@endsection
