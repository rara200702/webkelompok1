@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<h1 class="h3 mb-4">Edit Produk</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.products._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
