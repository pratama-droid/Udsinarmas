<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Sinar Mas POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f4f6fb; }
        .navbar-brand small { font-weight:400; opacity:.75; }
        .card { border:0; box-shadow:0 1px 3px rgba(16,24,40,.08); }
        .stat-icon { width:46px; height:46px; border-radius:12px; display:grid; place-items:center; font-size:1.4rem; }
        @media print { .no-print { display:none !important; } body { background:#fff; } .card { box-shadow:none; } }
    </style>
    @stack('head')
</head>
<body>
@php($notif = \App\Models\Product::perluRestok()->count())
<nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-gear-wide-connected"></i> Sinar Mas <small>POS Sparepart</small></a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" href="{{ route('pos.index') }}">Kasir</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Data Sparepart</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}" href="{{ route('stock-in.index') }}">Barang Masuk</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('reports.*') ? 'active' : '' }}" data-bs-toggle="dropdown" href="#">Laporan</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('reports.stok') }}">Laporan Stok</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.penjualan') }}">Laporan Penjualan</a></li>
                        <li><a class="dropdown-item" href="{{ route('reports.barang-masuk') }}">Laporan Barang Masuk</a></li>
                    </ul>
                </li>
            </ul>
            <a href="{{ route('products.index', ['status' => 'menipis']) }}" class="btn btn-sm btn-light position-relative me-3" title="Stok minimum">
                <i class="bi bi-bell-fill text-warning"></i>
                @if($notif)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notif }}</span>@endif
            </a>
            <span class="text-white me-3 small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 py-4">
    @if(session('ok'))<div class="alert alert-success alert-dismissible fade show no-print">{{ session('ok') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('err'))<div class="alert alert-danger alert-dismissible fade show no-print">{{ session('err') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger no-print"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
