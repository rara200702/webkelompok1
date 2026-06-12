<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function isConfigured(): bool
    {
        return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'));
    }

    public function useSimulation(): bool
    {
        $simulation = config('midtrans.simulation');

        if ($simulation !== null) {
            return filter_var($simulation, FILTER_VALIDATE_BOOLEAN);
        }

        return app()->environment('local') && ! $this->isConfigured();
    }

    public function isAvailable(): bool
    {
        return $this->isConfigured() || $this->useSimulation();
    }

    public function configure(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createSnapToken(Order $order): string
    {
        $this->configure();

        $order->load('items');

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $this->truncate($order->customer_name, 50),
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'shipping_address' => $this->parseAddress($order->shipping_address),
            ],
            'item_details' => $this->buildItemDetails($order),
            'callbacks' => [
                'finish' => route('payment.finish', ['order_id' => $order->order_number]),
            ],
            'enabled_payments' => [
                'credit_card', 'bca_va', 'bni_va', 'bri_va', 'permata_va',
                'other_va', 'gopay', 'shopeepay', 'qris',
            ],
        ];

        $this->assertAmountsMatch($order, $params['item_details']);

        return Snap::getSnapToken($params);
    }

    public function syncOrderStatus(Order $order): Order
    {
        if (! $this->isConfigured()) {
            return $order;
        }

        $this->configure();

        try {
            $response = Transaction::status($order->order_number);
            $data = json_decode(json_encode($response), true);

            return $this->applyTransactionData($order, $data);
        } catch (\Exception $e) {
            report($e);

            return $order;
        }
    }

    public function handleNotification(?array $payload = null): ?Order
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $this->configure();

        try {
            if (empty($payload)) {
                $notif = new Notification();
                $data = json_decode(json_encode($notif->getResponse()), true);
            } else {
                $orderNumber = $payload['order_id'] ?? null;
                if (! $orderNumber) {
                    return null;
                }
                $data = json_decode(json_encode(Transaction::status($orderNumber)), true);
            }

            $orderNumber = $data['order_id'] ?? null;
            if (! $orderNumber) {
                return null;
            }

            $order = Order::where('order_number', $orderNumber)->first();

            if (! $order) {
                return null;
            }

            return $this->applyTransactionData($order, $data);
        } catch (\Exception $e) {
            report($e);

            return null;
        }
    }

    public function markAsPaid(Order $order, string $paymentType = 'simulation', ?string $transactionId = null): Order
    {
        if ($order->isPaid()) {
            return $order;
        }

        $order->update([
            'payment_status' => 'paid',
            'midtrans_payment_type' => $paymentType,
            'midtrans_transaction_id' => $transactionId ?? $this->generateSimulationTransactionId($order),
            'paid_at' => now(),
        ]);

        $this->reduceStock($order);

        return $order->fresh();
    }

    public function mapTransactionStatus(?string $transactionStatus, ?string $fraudStatus): string
    {
        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'challenge' ? 'pending' : 'paid';
        }

        if ($transactionStatus === 'settlement') {
            return 'paid';
        }

        if (in_array($transactionStatus, ['cancel', 'deny'], true)) {
            return 'failed';
        }

        if ($transactionStatus === 'expire') {
            return 'expired';
        }

        if ($transactionStatus === 'pending') {
            return 'pending';
        }

        return 'pending';
    }

    private function applyTransactionData(Order $order, array $data): Order
    {
        $wasPaid = $order->isPaid();

        $paymentStatus = $this->mapTransactionStatus(
            $data['transaction_status'] ?? null,
            $data['fraud_status'] ?? null
        );

        $order->update([
            'payment_status' => $paymentStatus,
            'midtrans_payment_type' => $data['payment_type'] ?? $order->midtrans_payment_type,
            'midtrans_transaction_id' => $data['transaction_id'] ?? $order->midtrans_transaction_id,
            'paid_at' => $paymentStatus === 'paid' ? ($order->paid_at ?? now()) : $order->paid_at,
        ]);

        if ($paymentStatus === 'paid' && ! $wasPaid) {
            $this->reduceStock($order);
        }

        return $order->fresh();
    }

    private function buildItemDetails(Order $order): array
    {
        $items = $order->items->map(fn ($item) => [
            'id' => (string) ($item->product_id ?? 'item-' . $item->id),
            'price' => (int) $item->price,
            'quantity' => (int) $item->quantity,
            'name' => $this->truncate($item->product_name, 50),
        ])->values()->toArray();

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'shipping',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        return $items;
    }

    private function assertAmountsMatch(Order $order, array $itemDetails): void
    {
        $sum = collect($itemDetails)->sum(fn ($item) => $item['price'] * $item['quantity']);

        if ((int) $sum !== (int) $order->total) {
            throw new \RuntimeException(
                "Total item ({$sum}) tidak sama dengan total pesanan ({$order->total})."
            );
        }
    }

    private function parseAddress(string $address): array
    {
        return [
            'first_name' => $this->truncate($address, 50),
            'address' => $this->truncate($address, 200),
            'city' => 'Jakarta',
            'postal_code' => '12345',
            'phone' => '08123456789',
            'country_code' => 'IDN',
        ];
    }

    private function truncate(string $value, int $length): string
    {
        return mb_substr(trim($value), 0, $length);
    }

    private function reduceStock(Order $order): void
    {
        $order->load('items.product');

        foreach ($order->items as $item) {
            if ($item->product && $item->product->stock > 0) {
                $item->product->decrement('stock', min($item->quantity, $item->product->stock));
            }
        }
    }

    public function generateSimulationTransactionId(Order $order): string
    {
        return 'MT-' . now()->format('YmdHis') . '-' . strtoupper(substr(md5($order->order_number . microtime()), 0, 6));
    }

    public function generateSimulationVaNumber(Order $order, string $paymentType = 'bca_va'): string
    {
        $prefix = match ($paymentType) {
            'bni_va' => '988',
            'bri_va' => '26215',
            'mandiri_va' => '88908',
            default => '8808',
        };

        return $prefix . str_pad((string) $order->id, 10, '0', STR_PAD_LEFT);
    }

    public function isVirtualAccountType(?string $type): bool
    {
        return $type !== null && str_ends_with($type, '_va');
    }

    public function paymentTypeLabel(?string $type): string
    {
        return match ($type) {
            'credit_card' => 'Kartu Kredit',
            'bca_va' => 'BCA Virtual Account',
            'bni_va' => 'BNI Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            default => 'Midtrans',
        };
    }
}
