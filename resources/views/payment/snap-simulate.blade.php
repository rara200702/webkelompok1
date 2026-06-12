@extends('layouts.app')

@section('title', 'Pembayaran')

@push('styles')
<style>
    body.snap-open { overflow: hidden; }
    .snap-backdrop {
        position: fixed; inset: 0; z-index: 1050;
        background: rgba(0,0,0,.55);
        display: flex; align-items: center; justify-content: center;
        padding: 1rem;
        font-family: 'Outfit', sans-serif;
    }
    .snap-modal {
        background: #fff;
        border-radius: 8px;
        width: 100%; max-width: 420px;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(0,0,0,.25);
        display: flex; flex-direction: column;
        animation: snapIn .25s ease;
    }
    @keyframes snapIn {
        from { opacity: 0; transform: scale(.96) translateY(8px); }
        to { opacity: 1; transform: none; }
    }
    .snap-header {
        background: linear-gradient(135deg, #00aed6 0%, #0088b0 100%);
        color: #fff; padding: 1rem 1.25rem;
    }
    .snap-header .merchant { font-size: .8rem; opacity: .9; }
    .snap-header .amount { font-size: 1.35rem; font-weight: 700; }
    .snap-header .order-id { font-size: .75rem; opacity: .85; }
    .snap-body { overflow-y: auto; flex: 1; }
    .snap-section-title {
        font-size: .7rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: .05em; color: #888; padding: .75rem 1.25rem .35rem;
    }
    .snap-method {
        display: flex; align-items: center; gap: .75rem;
        padding: .85rem 1.25rem; border: none; background: #fff;
        width: 100%; text-align: left; border-bottom: 1px solid #f0f0f0;
        cursor: pointer; transition: background .15s;
    }
    .snap-method:hover { background: #f8fcfd; }
    .snap-method-icon {
        width: 40px; height: 28px; border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        font-size: .65rem; font-weight: 700; color: #fff; flex-shrink: 0;
    }
    .snap-method-label { font-size: .9rem; font-weight: 500; color: #333; }
    .snap-method-sub { font-size: .75rem; color: #999; }
    .snap-footer {
        padding: .6rem 1rem; text-align: center;
        font-size: .7rem; color: #aaa; border-top: 1px solid #f0f0f0;
    }
    .snap-footer img { height: 14px; vertical-align: middle; margin-left: 4px; opacity: .7; }
    .snap-panel { display: none; }
    .snap-panel.active { display: block; }
    .snap-back {
        display: inline-flex; align-items: center; gap: .35rem;
        border: none; background: none; color: #00aed6;
        font-size: .85rem; font-weight: 500; padding: .75rem 1.25rem .25rem;
        cursor: pointer;
    }
    .snap-detail { padding: 0 1.25rem 1.25rem; }
    .snap-va-box {
        background: #f4fafc; border: 1px dashed #00aed6;
        border-radius: 8px; padding: 1rem; text-align: center; margin: 1rem 0;
    }
    .snap-va-num {
        font-size: 1.4rem; font-weight: 700; letter-spacing: .08em;
        color: #0088b0; font-family: monospace;
    }
    .snap-qr {
        width: 160px; height: 160px; margin: 1rem auto;
        background: #fff; border: 1px solid #eee; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        position: relative;
    }
    .snap-qr::before, .snap-qr::after {
        content: ''; position: absolute; width: 24px; height: 24px;
        border: 3px solid #333;
    }
    .snap-qr::before { top: 12px; left: 12px; border-right: none; border-bottom: none; }
    .snap-qr::after { bottom: 12px; right: 12px; border-left: none; border-top: none; }
    .snap-form-label { font-size: .8rem; color: #666; margin-bottom: .25rem; }
    .snap-input {
        width: 100%; border: 1px solid #ddd; border-radius: 6px;
        padding: .55rem .75rem; font-size: .9rem; margin-bottom: .75rem;
    }
    .snap-btn-pay {
        width: 100%; background: #00aed6; color: #fff; border: none;
        border-radius: 6px; padding: .75rem; font-weight: 600;
        font-size: .95rem; cursor: pointer; transition: background .15s;
    }
    .snap-btn-pay:hover { background: #0099be; }
    .snap-btn-pay:disabled { opacity: .6; cursor: not-allowed; }
    .snap-processing {
        text-align: center; padding: 2.5rem 1.25rem;
    }
    .snap-spinner {
        width: 40px; height: 40px; border: 3px solid #e8f7fb;
        border-top-color: #00aed6; border-radius: 50%;
        animation: spin .7s linear infinite; margin: 0 auto 1rem;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .snap-close {
        position: absolute; top: .75rem; right: .75rem;
        background: rgba(255,255,255,.2); border: none; color: #fff;
        width: 28px; height: 28px; border-radius: 50%;
        font-size: 1.1rem; line-height: 1; cursor: pointer;
    }
    .snap-header-wrap { position: relative; }
    .page-loading { text-align: center; padding: 4rem 1rem; }
</style>
@endpush

@php
    $vaBanks = [
        ['id' => 'bca_va', 'icon' => 'BCA', 'color' => '#00529c', 'label' => 'BCA Virtual Account', 'sub' => 'ATM / m-BCA / KlikBCA', 'prefix' => '8808'],
        ['id' => 'bni_va', 'icon' => 'BNI', 'color' => '#f15a22', 'label' => 'BNI Virtual Account', 'sub' => 'ATM / m-BNI / Internet Banking', 'prefix' => '988'],
        ['id' => 'bri_va', 'icon' => 'BRI', 'color' => '#00529c', 'label' => 'BRI Virtual Account', 'sub' => 'ATM / BRImo / Internet Banking', 'prefix' => '26215'],
        ['id' => 'mandiri_va', 'icon' => 'MDR', 'color' => '#003d79', 'label' => 'Mandiri Virtual Account', 'sub' => 'ATM / Livin\' / Internet Banking', 'prefix' => '88908'],
    ];
@endphp

@section('content')
<div class="page-loading" id="page-loading">
    <div class="snap-spinner"></div>
    <p class="text-muted small">Memuat pembayaran Midtrans...</p>
</div>

<div class="snap-backdrop" id="snap-backdrop" style="display:none;">
    <div class="snap-modal" role="dialog" aria-label="Midtrans Payment">
        <div class="snap-header-wrap">
            <button type="button" class="snap-close" id="snap-close" aria-label="Tutup">&times;</button>
            <div class="snap-header">
                <div class="merchant">A3 Meuble</div>
                <div class="amount">{{ $order->formatted_total }}</div>
                <div class="order-id">Order #{{ $order->order_number }}</div>
            </div>
        </div>

        <div class="snap-body">
            {{-- Panel: pilih metode --}}
            <div class="snap-panel active" id="panel-methods">
                <div class="snap-section-title">Pilih Metode Pembayaran</div>
                <button type="button" class="snap-method" data-method="credit_card">
                    <div class="snap-method-icon" style="background:#1a1f71;">VISA</div>
                    <div>
                        <div class="snap-method-label">Kartu Kredit / Debit</div>
                        <div class="snap-method-sub">Visa, Mastercard, JCB</div>
                    </div>
                </button>
                <div class="snap-section-title" style="padding-top:.5rem;">Transfer Bank (Virtual Account)</div>
                @foreach($vaBanks as $bank)
                <button type="button" class="snap-method" data-method="{{ $bank['id'] }}">
                    <div class="snap-method-icon" style="background:{{ $bank['color'] }};">{{ $bank['icon'] }}</div>
                    <div>
                        <div class="snap-method-label">{{ $bank['label'] }}</div>
                        <div class="snap-method-sub">{{ $bank['sub'] }}</div>
                    </div>
                </button>
                @endforeach
                <div class="snap-section-title">E-Wallet &amp; Lainnya</div>
                <button type="button" class="snap-method" data-method="gopay">
                    <div class="snap-method-icon" style="background:#00aed6;">GOPAY</div>
                    <div>
                        <div class="snap-method-label">GoPay</div>
                        <div class="snap-method-sub">Bayar via aplikasi Gojek</div>
                    </div>
                </button>
                <button type="button" class="snap-method" data-method="shopeepay">
                    <div class="snap-method-icon" style="background:#ee4d2d;">SPAY</div>
                    <div>
                        <div class="snap-method-label">ShopeePay</div>
                        <div class="snap-method-sub">Bayar via aplikasi Shopee</div>
                    </div>
                </button>
                <button type="button" class="snap-method" data-method="qris">
                    <div class="snap-method-icon" style="background:#333;">QRIS</div>
                    <div>
                        <div class="snap-method-label">QRIS</div>
                        <div class="snap-method-sub">Scan dengan e-wallet / m-banking</div>
                    </div>
                </button>
            </div>

            {{-- Panel: kartu kredit --}}
            <div class="snap-panel" id="panel-credit_card">
                <button type="button" class="snap-back" data-back>&larr; Ganti metode</button>
                <div class="snap-detail">
                    <div class="snap-form-label">Nomor Kartu</div>
                    <input type="text" class="snap-input" value="4811 1111 1111 1114" readonly>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="snap-form-label">Masa Berlaku</div>
                            <input type="text" class="snap-input" value="01/28" readonly>
                        </div>
                        <div class="col-6">
                            <div class="snap-form-label">CVV</div>
                            <input type="text" class="snap-input" value="123" readonly>
                        </div>
                    </div>
                    <button type="button" class="snap-btn-pay" data-pay="credit_card">Bayar {{ $order->formatted_total }}</button>
                </div>
            </div>

            @foreach($vaBanks as $bank)
            <div class="snap-panel" id="panel-{{ $bank['id'] }}">
                <button type="button" class="snap-back" data-back>&larr; Ganti metode</button>
                <div class="snap-detail">
                    <p class="small text-muted mb-2">Transfer ke nomor Virtual Account berikut:</p>
                    <div class="snap-va-box">
                        <div class="small text-muted">{{ $bank['label'] }}</div>
                        <div class="snap-va-num">{{ $bank['prefix'] }}{{ str_pad($order->id, 10, '0', STR_PAD_LEFT) }}</div>
                        <div class="small text-muted mt-1">a.n. A3 Meuble</div>
                    </div>
                    <p class="small text-muted">Selesaikan pembayaran dalam <strong>24 jam</strong>.</p>
                    <button type="button" class="snap-btn-pay mb-2" data-pay="{{ $bank['id'] }}" data-action="pending">Dapatkan VA &amp; Bayar Nanti</button>
                    <button type="button" class="snap-btn-pay" style="background:#28a745;" data-pay="{{ $bank['id'] }}" data-action="success">Saya Sudah Transfer</button>
                </div>
            </div>
            @endforeach

            {{-- Panel: GoPay --}}
            <div class="snap-panel" id="panel-gopay">
                <button type="button" class="snap-back" data-back>&larr; Ganti metode</button>
                <div class="snap-detail text-center">
                    <div style="font-size:3rem;margin:1rem 0;">📱</div>
                    <p class="small text-muted">Buka aplikasi <strong>Gojek</strong>, konfirmasi pembayaran GoPay sebesar <strong>{{ $order->formatted_total }}</strong>.</p>
                    <button type="button" class="snap-btn-pay" data-pay="gopay">Konfirmasi di GoPay</button>
                </div>
            </div>

            {{-- Panel: ShopeePay --}}
            <div class="snap-panel" id="panel-shopeepay">
                <button type="button" class="snap-back" data-back>&larr; Ganti metode</button>
                <div class="snap-detail text-center">
                    <div style="font-size:3rem;margin:1rem 0;">🛍️</div>
                    <p class="small text-muted">Buka aplikasi <strong>Shopee</strong>, konfirmasi pembayaran ShopeePay sebesar <strong>{{ $order->formatted_total }}</strong>.</p>
                    <button type="button" class="snap-btn-pay" data-pay="shopeepay">Konfirmasi di ShopeePay</button>
                </div>
            </div>

            {{-- Panel: QRIS --}}
            <div class="snap-panel" id="panel-qris">
                <button type="button" class="snap-back" data-back>&larr; Ganti metode</button>
                <div class="snap-detail text-center">
                    <div class="snap-qr"><span style="font-size:2.5rem;">⬛</span></div>
                    <p class="small text-muted">Scan QR code dengan aplikasi e-wallet atau m-banking Anda.</p>
                    <button type="button" class="snap-btn-pay" data-pay="qris">Simulasikan Scan Berhasil</button>
                </div>
            </div>

            {{-- Panel: OTP kartu --}}
            <div class="snap-panel" id="panel-otp">
                <div class="snap-detail text-center">
                    <p class="fw-semibold mb-1">Verifikasi OTP</p>
                    <p class="small text-muted mb-3">Masukkan kode OTP yang dikirim ke nomor Anda.</p>
                    <input type="text" class="snap-input text-center" value="112233" readonly style="letter-spacing:.3em;font-size:1.2rem;">
                    <button type="button" class="snap-btn-pay" id="btn-confirm-otp">Konfirmasi</button>
                </div>
            </div>

            {{-- Panel: processing --}}
            <div class="snap-panel" id="panel-processing">
                <div class="snap-processing">
                    <div class="snap-spinner"></div>
                    <p class="fw-semibold mb-1">Memproses pembayaran...</p>
                    <p class="small text-muted">Mohon tunggu, jangan tutup halaman ini.</p>
                </div>
            </div>
        </div>

        <div class="snap-footer">
            Powered by <strong style="color:#00aed6;">Midtrans</strong>
        </div>
    </div>
</div>

<form id="simulate-form" action="{{ route('payment.simulate', $order) }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="action" id="form-action" value="success">
    <input type="hidden" name="payment_type" id="form-payment-type" value="credit_card">
</form>
@endsection

@push('scripts')
<script>
(function () {
    const backdrop = document.getElementById('snap-backdrop');
    const pageLoading = document.getElementById('page-loading');
    const form = document.getElementById('simulate-form');
    const formAction = document.getElementById('form-action');
    const formPaymentType = document.getElementById('form-payment-type');
    let currentMethod = 'credit_card';
    let pendingAction = 'success';

    function showPanel(id) {
        document.querySelectorAll('.snap-panel').forEach(p => p.classList.remove('active'));
        const panel = document.getElementById('panel-' + id);
        if (panel) panel.classList.add('active');
    }

    function openSnap() {
        pageLoading.style.display = 'none';
        backdrop.style.display = 'flex';
        document.body.classList.add('snap-open');
        showPanel('methods');
    }

    function submitPayment(action, paymentType) {
        formAction.value = action;
        formPaymentType.value = paymentType;
        showPanel('processing');
        setTimeout(() => form.submit(), 1800);
    }

    document.querySelectorAll('.snap-method').forEach(btn => {
        btn.addEventListener('click', () => {
            currentMethod = btn.dataset.method;
            showPanel(currentMethod);
        });
    });

    document.querySelectorAll('[data-back]').forEach(btn => {
        btn.addEventListener('click', () => showPanel('methods'));
    });

    document.querySelectorAll('[data-pay]').forEach(btn => {
        btn.addEventListener('click', () => {
            currentMethod = btn.dataset.pay;
            const action = btn.dataset.action || 'success';

            if (currentMethod === 'credit_card' && action === 'success') {
                pendingAction = action;
                showPanel('otp');
                return;
            }

            submitPayment(action, currentMethod);
        });
    });

    document.getElementById('btn-confirm-otp').addEventListener('click', () => {
        submitPayment(pendingAction, currentMethod);
    });

    document.getElementById('snap-close').addEventListener('click', () => {
        if (confirm('Batalkan pembayaran?')) {
            window.location.href = @json(route('payment.pending', $order));
        }
    });

    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) {
            document.getElementById('snap-close').click();
        }
    });

    window.addEventListener('load', () => setTimeout(openSnap, 500));
})();
</script>
@endpush
