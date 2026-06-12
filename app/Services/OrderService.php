<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private CartService $cart,
    ) {}

    public function createFromCart(array $customerData, string $paymentMethod): Order
    {
        if ($this->cart->isEmpty()) {
            throw new \InvalidArgumentException('Keranjang kosong.');
        }

        $shippingCost = config('midtrans.shipping_cost');
        $subtotal = $this->cart->subtotal();
        $total = $subtotal + $shippingCost;

        return DB::transaction(function () use ($customerData, $paymentMethod, $shippingCost, $subtotal, $total) {
            $order = Order::create([
                'user_id' => $customerData['user_id'] ?? null,
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'],
                'shipping_address' => $customerData['shipping_address'],
                'notes' => $customerData['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
            ]);

            foreach ($this->cart->items() as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'A3-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
