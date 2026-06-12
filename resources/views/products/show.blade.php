@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 opacity-75">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-white-50">Koleksi</a></li>
                <li class="breadcrumb-item active text-white">{{ Str::limit($product->name, 40) }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5 align-items-start">
        <div class="col-lg-6">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid product-detail-img w-100">
        </div>
        <div class="col-lg-6">
            <span class="badge-cat d-inline-block mb-3" style="position:static;background:var(--a3-cream);">{{ $product->category->name }}</span>
            @if($product->is_featured)
                <span class="badge-featured d-inline-block mb-3 ms-1" style="position:static;">UNGGULAN</span>
            @endif
            <h1 class="font-display display-6 mb-3">{{ $product->name }}</h1>
            <p class="detail-price mb-4">{{ $product->formatted_price }}</p>
            <p class="text-muted mb-4" style="font-size:1.05rem;line-height:1.8;">{{ $product->description }}</p>
            <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1px solid var(--a3-sand);">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Ketersediaan</span>
                    <strong class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $product->stock > 0 ? $product->stock . ' unit tersedia' : 'Stok habis' }}
                    </strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kategori</span>
                    <strong>{{ $product->category->name }}</strong>
                </div>
            </div>
            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="input-group" style="max-width: 140px;">
                        <span class="input-group-text">Qty</span>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-a3-gold btn-lg">+ Keranjang</button>
                </form>
            @else
                <div class="alert alert-warning rounded-3 mb-4">Stok habis — hubungi kami untuk pre-order.</div>
            @endif
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="btn btn-a3-primary me-2">
                Lihat {{ $product->category->name }}
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-a3-outline">Semua Produk</a>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <hr class="my-5 opacity-25">
        <p class="section-label">Anda mungkin suka</p>
        <h3 class="section-title font-display">Produk Terkait</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
                <div class="col-md-6 col-lg-3">
                    @include('partials.product-card', ['product' => $related])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
