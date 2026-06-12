@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="font-display mb-0">Checkout</h1>
    </div>
</div>

<div class="container pb-5">
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1px solid var(--a3-sand);">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="font-display mb-0">Data Pemesan</h5>
                        <a href="{{ route('account.edit') }}" class="small">Ubah profil</a>
                    </div>
                    <div class="p-3 rounded-3 mb-4" style="background:var(--a3-cream);">
                        <div class="row g-2 small">
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Nama</span>
                                <strong>{{ $user->name }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Telepon</span>
                                <strong>{{ $user->phone }}</strong>
                            </div>
                            <div class="col-12">
                                <span class="text-muted d-block">Email</span>
                                <strong>{{ $user->email }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="3" required placeholder="Jl. ..., RT/RW, Kelurahan, Kecamatan, Kota">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Isi alamat tujuan pengiriman untuk pesanan ini.</div>
                    </div>
                    <div>
                        <label class="form-label">Catatan pesanan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: warna preferensi, patokan rumah...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="p-4 rounded-3" style="background:#fff;border:1px solid var(--a3-sand);">
                    <h5 class="font-display mb-4">Metode Pembayaran</h5>
                    @error('payment_method')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                    @if($midtransEnabled)
                        <label class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2 border" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="midtrans" class="mt-1" @checked(old('payment_method', 'midtrans') === 'midtrans') required>
                            <div>
                                <strong>Payment Gateway (Midtrans)</strong>
                                <p class="text-muted small mb-0">Transfer bank, e-wallet, QRIS, kartu kredit</p>
                            </div>
                        </label>
                    @endif

                    <label class="d-flex align-items-start gap-3 p-3 rounded-3 border" style="cursor:pointer;">
                        <input type="radio" name="payment_method" value="bank_transfer" class="mt-1" @checked(old('payment_method') === 'bank_transfer' || !$midtransEnabled) required>
                        <div>
                            <strong>Transfer Bank Manual</strong>
                            <p class="text-muted small mb-0">Transfer ke rekening A3 Meuble, konfirmasi oleh admin</p>
                        </div>
                    </label>

                    @unless($midtransEnabled)
                        <p class="text-muted small mt-2 mb-0">* Payment gateway tidak aktif — gunakan transfer bank.</p>
                    @endunless
                </div>
            </div>

            <div class="col-lg-5">
                <div class="p-4 rounded-3 sticky-top" style="top:100px;background:#fff;border:1px solid var(--a3-sand);">
                    <h5 class="font-display mb-3">Pesanan Anda</h5>
                    @foreach($items as $item)
                        <div class="d-flex justify-content-between small mb-2">
                            <span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                            <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Ongkir</span>
                        <span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong class="price-tag">Rp {{ number_format($subtotal + $shippingCost, 0, ',', '.') }}</strong>
                    </div>
                    <button type="submit" class="btn btn-a3-gold w-100 btn-lg">Buat Pesanan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
