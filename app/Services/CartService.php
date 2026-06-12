<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function items(): Collection
    {
        $cart = session(self::SESSION_KEY, []);

        return collect($cart)->map(function ($item) {
            $product = Product::with('category')->find($item['product_id']);

            if (! $product) {
                return null;
            }

            $qty = (int) $item['quantity'];

            return [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $product->price * $qty,
            ];
        })->filter();
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $product = Product::findOrFail($productId);

        if ($product->stock < 1) {
            throw new \InvalidArgumentException('Produk tidak tersedia.');
        }

        $cart = session(self::SESSION_KEY, []);
        $currentQty = $cart[$productId]['quantity'] ?? 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $product->stock) {
            throw new \InvalidArgumentException('Stok tidak mencukupi. Maksimal ' . $product->stock . ' unit.');
        }

        $cart[$productId] = ['product_id' => $productId, 'quantity' => $newQty];
        session([self::SESSION_KEY => $cart]);
    }

    public function update(int $productId, int $quantity): void
    {
        $product = Product::findOrFail($productId);
        $cart = session(self::SESSION_KEY, []);

        if ($quantity < 1) {
            unset($cart[$productId]);
        } else {
            if ($quantity > $product->stock) {
                throw new \InvalidArgumentException('Stok tidak mencukupi.');
            }
            $cart[$productId] = ['product_id' => $productId, 'quantity' => $quantity];
        }

        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return $this->items()->sum('quantity');
    }

    public function subtotal(): int
    {
        return $this->items()->sum('subtotal');
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }
}
