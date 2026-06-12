@extends('layouts.admin')

@section('title', $order->order_number)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $order->order_number }}</h1>
        <span class="badge bg-{{ $order->status_badge_class }}">{{ $order->status_label }}</span>
    </div>
    @if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
        <form action="{{ route('admin.orders.confirm', $order) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi pembayaran lunas?')">Konfirmasi Lunas</button>
        </form>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 mb-4">
            <h5 class="mb-3">Item Pesanan</h5>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->formatted_price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->formatted_subtotal }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card p-4 mb-4">
            <h5 class="mb-3">Pelanggan</h5>
            <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
            <p class="mb-1 small">{{ $order->customer_email }}</p>
            <p class="mb-3 small">{{ $order->customer_phone }}</p>
            <p class="small text-muted mb-0">{{ $order->shipping_address }}</p>
            @if($order->notes)
                <hr>
                <p class="small mb-0"><strong>Catatan:</strong> {{ $order->notes }}</p>
            @endif
        </div>
        <div class="admin-card p-4">
            <h5 class="mb-3">Pembayaran</h5>
            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-2"><span>Ongkir</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
            <hr>
            <div class="d-flex justify-content-between mb-2"><strong>Total</strong><strong>{{ $order->formatted_total }}</strong></div>
            <p class="small text-muted mb-0">Metode: {{ $order->payment_method === 'midtrans' ? 'Midtrans' : 'Transfer Bank' }}</p>
            @if($order->paid_at)
                <p class="small text-success mb-0 mt-2">Dibayar: {{ $order->paid_at->format('d M Y H:i') }}</p>
            @endif
        </div>
    </div>
</div>
<a href="{{ route('admin.orders.index') }}" class="btn btn-link">← Kembali</a>
@endsection
