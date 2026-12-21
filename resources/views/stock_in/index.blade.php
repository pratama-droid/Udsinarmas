@extends('layouts.app')
@section('title','Riwayat Barang Masuk')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Riwayat Barang Masuk</h4>
    <a href="{{ route('stock-in.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Input Barang Masuk</a></div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table table-sm align-middle">
        <thead><tr><th>Tanggal</th><th>Kode</th><th>Sparepart</th><th class="text-end">Qty</th><th class="text-end">Harga Beli</th><th>Supplier</th><th>Petugas</th></tr></thead>
        <tbody>
        @forelse($items as $i)
            <tr><td>{{ $i->tanggal->format('d/m/Y') }}</td><td class="small text-muted">{{ $i->product->kode }}</td><td>{{ $i->product->nama }}</td>
                <td class="text-end">+{{ $i->qty }}</td><td class="text-end">{{ number_format($i->harga_beli,0,',','.') }}</td><td>{{ $i->supplier }}</td><td>{{ $i->user->name ?? '-' }}</td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>@endforelse
        </tbody></table></div>
    {{ $items->links('pagination::bootstrap-5') }}
</div></div>
@endsection
