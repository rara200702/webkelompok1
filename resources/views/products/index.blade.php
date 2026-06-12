@extends('layouts.app')

@section('title', 'Koleksi')

@section('content')
<div class="page-header">
    <div class="container">
        <p class="hero-badge mb-2 d-inline-block">Katalog</p>
        <h1 class="font-display">Koleksi A3 Meuble</h1>
        <p class="opacity-75 mb-0">Temukan furniture pilihan untuk setiap sudut rumah Anda</p>
    </div>
</div>

<div class="container pb-5">
    <form method="GET" class="filter-bar row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label small text-muted">Cari produk</label>
            <input type="text" name="cari" class="form-control" placeholder="Nama produk..." value="{{ request('cari') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small text-muted">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('kategori') === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-a3-primary w-100">Terapkan Filter</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-lg-4">
                @include('partials.product-card', ['product' => $product])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Tidak ada produk ditemukan.</p>
                <a href="{{ route('products.index') }}" class="btn btn-a3-outline mt-2">Reset filter</a>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
