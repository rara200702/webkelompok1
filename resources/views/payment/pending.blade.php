@extends('layouts.app')

@section('title', 'Menunggu Pembayaran')

@section('content')
<div class="container py-5 text-center">
    <div class="payment-icon mx-auto mb-3">⏳</div>
    <h1 class="font-display mb-2">Menunggu Pembayaran</h1>
    <p class="text-muted mb-1">No. Pesanan: <strong>{{ $order->order_number }}</strong></p>
    <p class="detail-price mb-4">{{ $order->formatted_total }}</p>
    <span class="badge bg-warning text-dark mb-4" id="status-badge">{{ $order->status_label }}</span>

    @if(session('error'))
        <div class="alert alert-danger col-lg-6 mx-auto">{{ session('error') }}</div>
    @endif

    @if($order->payment_method === 'midtrans' && app(\App\Services\MidtransService::class)->isVirtualAccountType($order->midtrans_payment_type) && $order->midtrans_transaction_id)
        <div class="col-lg-6 mx-auto mb-4 p-4 rounded-3 text-start" style="background:#f4fafc;border:1px dashed #00aed6;">
            <p class="small text-muted mb-1">{{ app(\App\Services\MidtransService::class)->paymentTypeLabel($order->midtrans_payment_type) }}</p>
            <p class="h4 fw-bold mb-1" style="color:#0088b0;letter-spacing:.05em;">{{ $order->midtrans_transaction_id }}</p>
            <p class="small text-muted mb-0">a.n. A3 Meuble — Total: <strong>{{ $order->formatted_total }}</strong></p>
        </div>
    @endif

    @if($order->payment_method === 'midtrans' && !app(\App\Services\MidtransService::class)->useSimulation())
        <p class="small text-muted mb-3" id="sync-hint">Memeriksa status pembayaran...</p>
    @endif

    <div class="d-flex gap-2 justify-content-center flex-wrap">
        @if($order->payment_method === 'midtrans')
            <a href="{{ route('payment.pay', $order) }}" class="btn btn-a3-gold">Lanjutkan Pembayaran</a>
            @if(app(\App\Services\MidtransService::class)->useSimulation() && app(\App\Services\MidtransService::class)->isVirtualAccountType($order->midtrans_payment_type))
                <form action="{{ route('payment.simulate', $order) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="action" value="success">
                    <input type="hidden" name="payment_type" value="{{ $order->midtrans_payment_type }}">
                    <button type="submit" class="btn btn-success">Konfirmasi Sudah Bayar</button>
                </form>
            @endif
        @else
            <a href="{{ route('payment.bank', $order) }}" class="btn btn-a3-gold">Lihat Rekening</a>
        @endif
        <a href="{{ route('home') }}" class="btn btn-a3-outline">Ke Beranda</a>
    </div>
</div>
@endsection

@push('scripts')
@if($order->payment_method === 'midtrans' && app(\App\Services\MidtransService::class)->isConfigured())
<script>
    const syncUrl = @json(route('payment.sync', $order));
    const csrfToken = @json(csrf_token());
    let attempts = 0;

    function checkStatus() {
        attempts++;
        fetch(syncUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        })
            .then(r => r.json())
            .then(data => {
                if (data.paid) {
                    window.location.href = data.redirect;
                    return;
                }
                if (attempts < 20) {
                    setTimeout(checkStatus, 3000);
                } else {
                    document.getElementById('sync-hint').textContent =
                        'Belum terkonfirmasi. Jika sudah bayar, tunggu beberapa menit atau klik Lanjutkan Pembayaran.';
                }
            });
    }

    setTimeout(checkStatus, 2000);
</script>
@endif
@endpush
