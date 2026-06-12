@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            <div class="payment-icon mx-auto mb-3">💳</div>
            <h1 class="font-display mb-2">Selesaikan Pembayaran</h1>
            <p class="text-muted mb-1">No. Pesanan: <strong>{{ $order->order_number }}</strong></p>
            <p class="detail-price mb-4">{{ $order->formatted_total }}</p>
            <p id="status-text" class="text-muted small mb-4">Memuat jendela pembayaran Midtrans...</p>
            <button id="pay-button" type="button" class="btn btn-a3-gold btn-lg px-5">Bayar Sekarang</button>
            <a href="{{ route('payment.pending', $order) }}" class="btn btn-link d-block mt-3">Cek status pembayaran</a>

            <div class="mt-4 p-3 rounded-3 text-start small text-muted" style="background:var(--a3-cream);">
                <strong>Sandbox — kartu uji:</strong><br>
                Visa sukses: <code>4811 1111 1111 1114</code> · CVV <code>123</code> · OTP <code>112233</code>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $clientKey }}"></script>
<script>
    const payButton = document.getElementById('pay-button');
    const statusText = document.getElementById('status-text');
    const syncUrl = @json(route('payment.sync', $order));
    const finishUrl = @json(route('payment.finish', ['order_id' => $order->order_number]));
    const pendingUrl = @json(route('payment.pending', $order));
    const failedUrl = @json(route('payment.failed', $order));
    const csrfToken = @json(csrf_token());

    function syncPayment(thenRedirect) {
        statusText.textContent = 'Memverifikasi pembayaran...';
        fetch(syncUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        })
            .then(r => r.json())
            .then(data => {
                if (data.paid) {
                    window.location.href = data.redirect;
                } else if (thenRedirect) {
                    window.location.href = thenRedirect;
                }
            })
            .catch(() => {
                if (thenRedirect) window.location.href = thenRedirect;
            });
    }

    function openSnap() {
        if (typeof snap === 'undefined') {
            statusText.textContent = 'Gagal memuat Midtrans. Klik tombol untuk coba lagi.';
            return;
        }

        statusText.textContent = 'Pilih metode pembayaran di jendela popup.';

        snap.pay(@json($snapToken), {
            onSuccess: function () {
                syncPayment(finishUrl);
            },
            onPending: function () {
                syncPayment(pendingUrl);
            },
            onError: function () {
                window.location.href = failedUrl;
            },
            onClose: function () {
                statusText.textContent = 'Pembayaran belum selesai. Klik "Bayar Sekarang" untuk melanjutkan.';
            }
        });
    }

    payButton.addEventListener('click', openSnap);

    window.addEventListener('load', function () {
        setTimeout(openSnap, 600);
    });
</script>
@endpush
