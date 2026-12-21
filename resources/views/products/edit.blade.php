@extends('layouts.app')
@section('title','Edit Sparepart')
@section('content')
<div class="card" style="max-width:900px"><div class="card-body">
    <h5 class="mb-3">Edit Sparepart</h5>
    <form method="POST" action="{{ route('products.update', $product) }}">@csrf @method('PUT') @include('products._form')</form>
</div></div>
@endsection
