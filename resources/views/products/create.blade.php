@extends('layouts.app')
@section('title','Tambah Sparepart')
@section('content')
<div class="card" style="max-width:900px"><div class="card-body">
    <h5 class="mb-3">Tambah Sparepart</h5>
    <form method="POST" action="{{ route('products.store') }}">@csrf @include('products._form')</form>
</div></div>
@endsection
