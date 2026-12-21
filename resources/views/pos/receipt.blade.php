@extends('layouts.app')
@section('title','Struk '.$sale->no_faktur)
@section('content')
@php($rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'))
<div class="card mx-auto" style="max-width:420px"><div class="card-body">
    <div class="text-center mb-3"><h5 class="mb-0">UD. SINAR MAS</h5><div class="small text-muted">Toko Sparepart Motor</div></div>
    <div class="small mb-2">{{ $sale->no_faktur }}<br>{{ $sale->created_at->format('d/m/Y H:i') }} · {{ $sale->user->name ?? '-' }}</div>
    <hr class="my-2">
    @foreach($sale->items as $it)
        <div class="d-flex justify-content-between small"><span>{{ $it->product->nama }}</span></div>
        <div class="d-flex justify-content-between small text-muted mb-1"><span>{{ $it->qty }} × {{ number_format($it->harga_jual,0,',','.') }}</span><span>{{ number_format($it->subtotal,0,',','.') }}</span></div>
    @endforeach
    <hr class="my-2">
    <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>{{ $rp($sale->total) }}</span></div>
    <div class="d-flex justify-content-between"><span>Bayar</span><span>{{ $rp($sale->bayar) }}</span></div>
    <div class="d-flex justify-content-between"><span>Kembali</span><span>{{ $rp($sale->kembali) }}</span></div>
    <p class="text-center small text-muted mt-3 mb-0">Terima kasih atas kunjungan Anda</p>
</div></div>
<div class="text-center mt-3 no-print">
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak</button>
    <a href="{{ route('pos.index') }}" class="btn btn-primary">Transaksi Baru</a>
</div>
@endsection
