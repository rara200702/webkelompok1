@extends('layouts.app')

@section('title', 'Pembayaran Gagal')

@section('content')
<div class="container py-5 text-center">
    <div class="payment-icon mx-auto mb-3" style="background:#f8d7da;">✕</div>
    <h1 class="font-display text-danger mb-2">Pembayaran Gagal</h1>
    <p class="text-muted mb-4">Pesanan {{ $order->order_number }} tidak dapat diproses.</p>
    @if($order->payment_method === 'midtrans')
        <a href="{{ route('payment.pay', $order) }}" class="btn btn-a3-gold me-2">Coba Lagi</a>
    @endif
    <a href="{{ route('cart.index') }}" class="btn btn-a3-outline">Kembali</a>
</div>
@endsection
