@extends('layouts.app')
@section('title','Laporan Barang Masuk')
@section('content')
<h4 class="mb-3">Laporan Barang Masuk</h4>
@include('reports._filter')
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-sm align-middle">
    <thead><tr><th>Tanggal</th><th>Kode</th><th>Sparepart</th><th class="text-end">Qty</th><th class="text-end">Harga Beli</th><th class="text-end">Total</th><th>Supplier</th></tr></thead>
    <tbody>
    @forelse($items as $i)
        <tr><td>{{ $i->tanggal->format('d/m/Y') }}</td><td class="small">{{ $i->product->kode }}</td><td>{{ $i->product->nama }}</td>
            <td class="text-end">{{ $i->qty }}</td><td class="text-end">{{ number_format($i->harga_beli,0,',','.') }}</td>
            <td class="text-end">{{ number_format($i->qty*$i->harga_beli,0,',','.') }}</td><td>{{ $i->supplier }}</td></tr>
    @empty<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>@endforelse
    </tbody>
    <tfoot><tr class="fw-bold"><td colspan="5" class="text-end">Total Pembelian</td><td class="text-end">{{ number_format($items->sum(fn($i)=>$i->qty*$i->harga_beli),0,',','.') }}</td><td></td></tr></tfoot>
</table></div></div></div>
@endsection
