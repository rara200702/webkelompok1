<div class="card product-card h-100">
    <div class="img-wrap">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        <span class="badge-cat">{{ $product->category->name }}</span>
        @if($product->is_featured)
            <span class="badge-featured">UNGGULAN</span>
        @endif
    </div>
    <div class="card-body d-flex flex-column">
        <h5 class="card-title font-display">{{ $product->name }}</h5>
        <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 72) }}</p>
        <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
            <div class="price-tag">
                {{ $product->formatted_price }}
            </div>
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-a3-primary">Lihat</a>
        </div>
    </div>
</div>
