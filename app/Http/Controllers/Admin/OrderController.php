<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::withCount('items')->latest();

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('cari')) {
            $search = $request->cari;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function confirmPaid(Order $order)
    {
        if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending') {
            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            foreach ($order->items as $item) {
                if ($item->product && $item->product->stock > 0) {
                    $item->product->decrement('stock', min($item->quantity, $item->product->stock));
                }
            }

            return back()->with('success', 'Pesanan ditandai sebagai lunas.');
        }

        return back()->with('error', 'Pesanan tidak dapat dikonfirmasi.');
    }
}
