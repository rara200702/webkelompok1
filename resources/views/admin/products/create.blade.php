@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<h1 class="h3 mb-4">Tambah Produk</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
