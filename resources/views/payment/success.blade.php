@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="container py-5 text-center">
    @unless($order->isPaid())
        <div class="alert alert-warning col-lg-6 mx-auto mb-4">
            Status pembayaran belum terkonfirmasi. Halaman ini akan diperbarui setelah pembayaran masuk.
            <a href="{{ route('payment.pending', $order) }}" class="alert-link">Cek status</a>
        </div>
    @endunless
    <div class="payment-icon mx-auto mb-3" style="background:#d4edda;font-size:2rem;">✓</div>
    <h1 class="font-display text-success mb-2">Pembayaran Berhasil!</h1>
    <p class="text-muted mb-1">Terima kasih, <strong>{{ $order->customer_name }}</strong></p>
    <p class="mb-2">Pesanan <strong>{{ $order->order_number }}</strong> — {{ $order->formatted_total }}</p>
    @if($order->payment_method === 'midtrans' && $order->midtrans_payment_type)
        <p class="text-muted small mb-1">
            Metode: <strong>{{ app(\App\Services\MidtransService::class)->paymentTypeLabel($order->midtrans_payment_type) }}</strong>
        </p>
        @if($order->midtrans_transaction_id)
            <p class="text-muted small mb-2">ID Transaksi: <code>{{ $order->midtrans_transaction_id }}</code></p>
        @endif
    @endif
    <p class="text-muted small mb-4">Konfirmasi telah dikirim ke {{ $order->customer_email }}</p>
    <a href="{{ route('products.index') }}" class="btn btn-a3-gold">Belanja Lagi</a>
</div>
@endsection
