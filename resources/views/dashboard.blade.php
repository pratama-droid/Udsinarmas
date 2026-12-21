@extends('layouts.app')
@section('content')
@php($rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'))
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Dashboard Stok Sparepart</h4>
    <a href="{{ route('pos.index') }}" class="btn btn-primary"><i class="bi bi-upc-scan"></i> Buka Kasir</a>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Jenis Sparepart', number_format($totalProduk), 'bi-box-seam', 'primary'],
        ['Total Unit Stok', number_format($totalStok), 'bi-stack', 'success'],
        ['Stok Menipis', $jumlahMenipis, 'bi-exclamation-triangle', 'warning'],
        ['Stok Habis', $jumlahHabis, 'bi-x-octagon', 'danger'],
        ['Penjualan Hari Ini', $rp($penjualanHariIni).' ('.$trxHariIni.' trx)', 'bi-cash-coin', 'info'],
        ['Nilai Persediaan', $rp($nilaiStok), 'bi-wallet2', 'secondary'],
    ] as [$label, $val, $icon, $color])
    <div class="col-6 col-lg-4 col-xl-2">
        <div class="card h-100"><div class="card-body d-flex gap-3 align-items-center">
            <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}-emphasis"><i class="bi {{ $icon }}"></i></div>
            <div><div class="text-muted small">{{ $label }}</div><div class="fw-bold">{{ $val }}</div></div>
        </div></div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between"><strong><i class="bi bi-bell text-warning"></i> Perlu Pengadaan (Stok ≤ Minimum)</strong>
                <a href="{{ route('products.index', ['status'=>'menipis']) }}" class="small">Lihat semua</a></div>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Kode</th><th>Nama</th><th class="text-end">Stok</th><th class="text-end">Min</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($restok as $p)
                    <tr><td class="small text-muted">{{ $p->kode }}</td><td>{{ $p->nama }}</td>
                        <td class="text-end fw-bold">{{ $p->stok }}</td><td class="text-end">{{ $p->stok_minimum }}</td>
                        <td>@if($p->status=='habis')<span class="badge bg-danger">Habis</span>@else<span class="badge bg-warning text-dark">Menipis</span>@endif</td></tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Semua stok aman 🎉</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-white"><strong>Sparepart Terlaris</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($terlaris as $t)
                    <li class="list-group-item d-flex justify-content-between"><span>{{ $t->product->nama }}</span><span class="badge bg-primary rounded-pill">{{ $t->total_qty }} terjual</span></li>
                @empty<li class="list-group-item text-muted">Belum ada penjualan.</li>@endforelse
            </ul>
        </div>
        <div class="card">
            <div class="card-header bg-white"><strong>Transaksi Terakhir</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($penjualanTerakhir as $s)
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="{{ route('pos.receipt', $s) }}">{{ $s->no_faktur }}</a><span>{{ $rp($s->total) }}</span></li>
                @empty<li class="list-group-item text-muted">Belum ada transaksi.</li>@endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
