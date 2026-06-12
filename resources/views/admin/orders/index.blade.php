@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="h3 mb-0">Pesanan</h1>
</div>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4">
        <input type="text" name="cari" class="form-control" placeholder="Cari no. pesanan / nama..." value="{{ request('cari') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
            <option value="paid" @selected(request('status') === 'paid')>Lunas</option>
            <option value="failed" @selected(request('status') === 'failed')>Gagal</option>
            <option value="expired" @selected(request('status') === 'expired')>Kedaluwarsa</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-dark w-100">Filter</button>
    </div>
</form>

<div class="admin-card overflow-hidden">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>No. Pesanan</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><code>{{ $order->order_number }}</code></td>
                    <td>
                        {{ $order->customer_name }}<br>
                        <small class="text-muted">{{ $order->customer_email }}</small>
                    </td>
                    <td>{{ $order->formatted_total }}</td>
                    <td>{{ $order->payment_method === 'midtrans' ? 'Midtrans' : 'Transfer' }}</td>
                    <td><span class="badge bg-{{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                    <td><small>{{ $order->created_at->format('d M Y H:i') }}</small></td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection
