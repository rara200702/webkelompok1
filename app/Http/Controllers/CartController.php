<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $shippingCost = config('midtrans.shipping_cost');

        return view('cart.index', compact('items', 'subtotal', 'shippingCost'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        try {
            $this->cart->add(
                (int) $validated['product_id'],
                (int) ($validated['quantity'] ?? 1)
            );
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, int $productId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        try {
            $this->cart->update($productId, (int) $validated['quantity']);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $productId)
    {
        $this->cart->remove($productId);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
