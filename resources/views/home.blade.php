@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero-a3">
    <div class="hero-a3-bg"></div>
    <div class="hero-a3-overlay"></div>
    <div class="container hero-a3-content">
        <div class="row">
            <div class="col-lg-8">
                <span class="hero-badge">A3 Meuble — Est. 2024</span>
                <h1 class="font-display">Furniture yang Menceritakan Gaya Hidup Anda</h1>
                <p class="lead">Kurasi koleksi sofa, meja, lemari, dan interior kamar tidur dengan craftsmanship premium dan desain timeless.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-a3-gold btn-lg">Jelajahi Koleksi</a>
                    <a href="{{ route('products.index', ['kategori' => 'sofa-kursi']) }}" class="btn btn-outline-light btn-lg rounded-3">Sofa & Kursi</a>
                </div>
                <div class="hero-stats">
                    <div>
                        <strong>{{ $categories->sum('products_count') }}+</strong>
                        <span>Produk tersedia</span>
                    </div>
                    <div>
                        <strong>{{ $categories->count() }}</strong>
                        <span>Kategori</span>
                    </div>
                    <div>
                        <strong>100%</strong>
                        <span>Bahan premium</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <p class="section-label text-center">Kategori</p>
        <h2 class="section-title font-display text-center">Temukan Ruang Impian Anda</h2>
        <div class="row g-4 mb-5">
            @php
                $icons = ['🛋️', '🪑', '🗄️', '🛏️'];
            @endphp
            @foreach($categories as $index => $category)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="category-card">
                        <div class="cat-icon">{{ $icons[$index % count($icons)] }}</div>
                        <h3 class="font-display">{{ $category->name }}</h3>
                        <p>{{ Str::limit($category->description, 60) }}</p>
                        <span class="cat-count">{{ $category->products_count }} produk →</span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="section-label mb-0">Pilihan Editor</p>
                <h2 class="section-title font-display mb-0">Koleksi Unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-a3-outline">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @forelse($featuredProducts as $product)
                <div class="col-md-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada produk unggulan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5" style="background: #fff;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">🚚</div>
                    <h5 class="font-display">Pengiriman Aman</h5>
                    <p class="text-muted small mb-0">Gratis ongkir area Jabodetabek dengan packing profesional.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">✦</div>
                    <h5 class="font-display">Material Premium</h5>
                    <p class="text-muted small mb-0">Kayu solid, kain import, dan finishing tahan lama.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon">◆</div>
                    <h5 class="font-display">Instalasi Gratis</h5>
                    <p class="text-muted small mb-0">Tim ahli siap merakit furniture di rumah Anda.</p>
                </div>
            </div>
        </div>

        <div class="cta-band">
            <h2 class="font-display">Siap Menata Ruang Baru?</h2>
            <p class="opacity-75 mb-4 mx-auto" style="max-width: 480px;">Konsultasi gratis dengan tim desain A3 Meuble untuk memilih furniture yang selaras dengan gaya Anda.</p>
            <a href="{{ route('products.index') }}" class="btn btn-a3-gold btn-lg">Mulai Belanja</a>
        </div>
    </div>
</section>
@endsection
