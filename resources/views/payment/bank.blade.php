@extends('layouts.app')

@section('title', 'Transfer Bank')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1px solid var(--a3-sand);box-shadow:var(--a3-shadow);">
                <div class="text-center mb-4">
                    <div class="payment-icon mx-auto mb-3">🏦</div>
                    <h1 class="font-display">Transfer Bank</h1>
                    <p class="text-muted">No. Pesanan: <strong>{{ $order->order_number }}</strong></p>
                </div>

                <div class="p-4 rounded-3 mb-4 text-center" style="background:var(--a3-cream);">
                    <p class="small text-muted mb-1">Transfer sejumlah</p>
                    <p class="detail-price mb-3">{{ $order->formatted_total }}</p>
                    <hr>
                    <p class="mb-1"><strong>{{ config('midtrans.bank_name') }}</strong></p>
                    <p class="fs-4 fw-bold mb-1">{{ config('midtrans.bank_account') }}</p>
                    <p class="text-muted mb-0">a.n. {{ config('midtrans.bank_holder') }}</p>
                </div>

                <p class="small text-muted text-center mb-4">
                    Cantumkan nomor pesanan <strong>{{ $order->order_number }}</strong> di berita transfer.
                    Admin akan mengonfirmasi pembayaran Anda.
                </p>

                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('payment.pending', $order) }}" class="btn btn-a3-primary">Cek Status</a>
                    <a href="{{ route('home') }}" class="btn btn-a3-outline">Ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
