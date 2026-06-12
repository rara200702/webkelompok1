@extends('layouts.app')

@section('title', 'Simulasi Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="alert alert-info border-0 rounded-3 mb-4">
                <strong>Mode simulasi aktif</strong> — API Midtrans belum diisi di <code>.env</code>.
                Anda tetap bisa menyelesaikan alur pembayaran untuk uji coba. Untuk pembayaran nyata, daftar di
                <a href="https://dashboard.sandbox.midtrans.com" target="_blank" rel="noopener">Midtrans Sandbox</a>
                lalu isi kunci API.
            </div>

            <div class="p-4 rounded-3 text-center" style="background:#fff;border:1px solid var(--a3-sand);box-shadow:var(--a3-shadow);">
                <div class="payment-icon mx-auto mb-3">💳</div>
                <h1 class="font-display mb-2">Gateway Pembayaran</h1>
                <p class="text-muted mb-1">Pesanan <strong>{{ $order->order_number }}</strong></p>
                <p class="detail-price mb-4">{{ $order->formatted_total }}</p>

                <p class="small text-muted mb-4">Pilih hasil simulasi pembayaran:</p>

                <div class="d-grid gap-2 col-md-8 mx-auto">
                    <form action="{{ route('payment.simulate', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="success">
                        <button type="submit" class="btn btn-a3-gold btn-lg w-100">✓ Simulasikan Pembayaran Berhasil</button>
                    </form>
                    <form action="{{ route('payment.simulate', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="pending">
                        <button type="submit" class="btn btn-outline-secondary w-100">⏳ Simulasikan Menunggu</button>
                    </form>
                    <form action="{{ route('payment.simulate', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="failed">
                        <button type="submit" class="btn btn-outline-danger w-100">✕ Simulasikan Gagal</button>
                    </form>
                </div>

                <hr class="my-4">
                <p class="small text-muted mb-2"><strong>Setelah dapat API Key Midtrans:</strong></p>
                <pre class="text-start small bg-light p-3 rounded-3 mb-0">MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx
MIDTRANS_SIMULATION=false</pre>
            </div>
        </div>
    </div>
</div>
@endsection
