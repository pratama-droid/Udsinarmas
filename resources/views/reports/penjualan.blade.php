@extends('layouts.app')
@section('title','Laporan Penjualan')
@section('content')
<h4 class="mb-3">Laporan Penjualan</h4>
@include('reports._filter')
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Jumlah Transaksi</div><div class="fs-4 fw-bold">{{ $sales->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Total Penjualan</div><div class="fs-4 fw-bold">Rp {{ number_format($sales->sum('total'),0,',','.') }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Estimasi Laba Kotor</div><div class="fs-4 fw-bold text-success">Rp {{ number_format($laba,0,',','.') }}</div></div></div></div>
</div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-sm align-middle">
    <thead><tr><th>Waktu</th><th>No. Faktur</th><th>Item</th><th>Kasir</th><th class="text-end">Total</th></tr></thead>
    <tbody>
    @forelse($sales as $s)
        <tr><td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
            <td><a href="{{ route('pos.receipt',$s) }}">{{ $s->no_faktur }}</a></td>
            <td class="small">{{ $s->items->map(fn($i) => $i->product->nama.' ×'.$i->qty)->join(', ') }}</td>
            <td>{{ $s->user->name ?? '-' }}</td><td class="text-end">{{ number_format($s->total,0,',','.') }}</td></tr>
    @empty<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>@endforelse
    </tbody></table></div></div></div>
@endsection
