<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orderService,
        private MidtransService $midtrans,
    ) {}

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal();
        $shippingCost = config('midtrans.shipping_cost');
        $midtransEnabled = $this->midtrans->isAvailable();
        $midtransSimulation = $this->midtrans->useSimulation();

        $user = Auth::user();

        return view('checkout.index', compact('items', 'subtotal', 'shippingCost', 'midtransEnabled', 'midtransSimulation', 'user'));
    }

    public function store(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $user = Auth::user();

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:midtrans,bank_transfer',
        ]);

        if (! $user->phone) {
            return redirect()->route('account.edit')
                ->with('error', 'Lengkapi nomor telepon di profil Anda sebelum checkout.');
        }

        $validated = array_merge($validated, [
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
        ]);

        if ($validated['payment_method'] === 'midtrans' && ! $this->midtrans->isAvailable()) {
            return back()->with('error', 'Payment gateway tidak tersedia. Pilih transfer bank.');
        }

        try {
            $order = $this->orderService->createFromCart($validated, $validated['payment_method']);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        $this->cart->clear();

        if ($validated['payment_method'] === 'bank_transfer') {
            return redirect()->route('payment.bank', $order)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        }

        return redirect()->route('payment.pay', $order);
    }
}
