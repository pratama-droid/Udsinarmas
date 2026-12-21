@extends('layouts.app')
@section('title','Data Sparepart')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h4 class="mb-0">Data Sparepart</h4>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Sparepart</a>
</div>
<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode / merek motor…"></div>
            <div class="col-md-3"><select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="menipis" @selected(request('status')=='menipis')>Menipis</option>
                <option value="habis" @selected(request('status')=='habis')>Habis</option>
            </select></div>
            <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
        </form>
        <div class="table-responsive"><table class="table table-hover align-middle">
            <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Motor</th><th>Rak</th><th class="text-end">H. Beli</th><th class="text-end">H. Jual</th><th class="text-end">Stok</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td class="small text-muted">{{ $p->kode }}</td><td>{{ $p->nama }}</td><td>{{ $p->kategori }}</td><td>{{ $p->merek_motor }}</td><td>{{ $p->lokasi_rak }}</td>
                    <td class="text-end">{{ number_format($p->harga_beli,0,',','.') }}</td>
                    <td class="text-end">{{ number_format($p->harga_jual,0,',','.') }}</td>
                    <td class="text-end fw-bold">{{ $p->stok }}</td>
                    <td>@if($p->status=='habis')<span class="badge bg-danger">Habis</span>@elseif($p->status=='menipis')<span class="badge bg-warning text-dark">Menipis</span>@else<span class="badge bg-success">Aman</span>@endif</td>
                    <td class="text-nowrap">
                        <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus sparepart ini?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty<tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data.</td></tr>@endforelse
            </tbody></table></div>
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
