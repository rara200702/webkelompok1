@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="font-display mb-0">Keranjang Belanja</h1>
    </div>
</div>

<div class="container pb-5">
    @if($items->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted fs-5 mb-4">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="btn btn-a3-gold">Mulai Belanja</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-0 overflow-hidden" style="background:#fff;border-radius:var(--a3-radius);box-shadow:var(--a3-shadow);">
                    <table class="table cart-table mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th width="120">Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item['product']->image_url }}" alt="">
                                            <div>
                                                <strong>{{ $item['product']->name }}</strong>
                                                <br><small class="text-muted">{{ $item['product']->category->name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item['product']->formatted_price }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item['product']->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->stock }}" class="form-control form-control-sm" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td><strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong></td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">&times;</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 rounded-3" style="background:#fff;border:1px solid var(--a3-sand);box-shadow:var(--a3-shadow);">
                    <h5 class="font-display mb-4">Ringkasan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Ongkir</span>
                        <span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong class="price-tag">Rp {{ number_format($subtotal + $shippingCost, 0, ',', '.') }}</strong>
                    </div>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-a3-gold w-100 btn-lg">Masuk untuk Checkout</a>
                        <p class="text-muted small text-center mt-2 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                    @else
                        <a href="{{ route('checkout.index') }}" class="btn btn-a3-gold w-100 btn-lg">Checkout</a>
                    @endguest
                    <a href="{{ route('products.index') }}" class="btn btn-link w-100 mt-2 text-muted">Lanjut belanja</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
