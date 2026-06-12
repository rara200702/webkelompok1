@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="admin-card p-3">
            <p class="text-muted small mb-1">Produk</p>
            <h3 class="mb-0">{{ $stats['products'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card p-3">
            <p class="text-muted small mb-1">Kategori</p>
            <h3 class="mb-0">{{ $stats['categories'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="admin-card p-3">
            <p class="text-muted small mb-1">Total Pesanan</p>
            <h3 class="mb-0">{{ $stats['orders'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 col-lg-3">
        <div class="admin-card p-3">
            <p class="text-muted small mb-1">Menunggu Bayar</p>
            <h3 class="mb-0 text-warning">{{ $stats['orders_pending'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 col-lg-3">
        <div class="admin-card p-3">
            <p class="text-muted small mb-1">Lunas</p>
            <h3 class="mb-0 text-success">{{ $stats['orders_paid'] }}</h3>
        </div>
    </div>
</div>

<h5 class="mb-3">Pesanan Terbaru</h5>
<div class="admin-card overflow-hidden">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->formatted_total }}</td>
                    <td><span class="badge bg-{{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted text-center py-3">Belum ada pesanan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
