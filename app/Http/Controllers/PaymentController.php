<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtrans) {}

    public function pay(Order $order)
    {
        if ($order->isPaid()) {
            return redirect()->route('payment.success', $order);
        }

        if ($order->payment_method !== 'midtrans') {
            return redirect()->route('payment.bank', $order);
        }

        if ($this->midtrans->useSimulation()) {
            return view('payment.snap-simulate', compact('order'));
        }

        if (! $this->midtrans->isConfigured()) {
            return redirect()->route('payment.bank', $order)
                ->with('error', 'Payment gateway belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env');
        }

        try {
            $order->refresh();
            $snapToken = $this->midtrans->createSnapToken($order);
            $order->update(['midtrans_snap_token' => $snapToken]);
        } catch (\Exception $e) {
            report($e);

            return redirect()->route('payment.pending', $order)
                ->with('error', 'Gagal memuat pembayaran: ' . $e->getMessage());
        }

        return view('payment.snap', [
            'order' => $order,
            'snapToken' => $order->midtrans_snap_token,
            'clientKey' => config('midtrans.client_key'),
            'isProduction' => config('midtrans.is_production'),
        ]);
    }

    public function simulatePay(Request $request, Order $order)
    {
        if (! $this->midtrans->useSimulation()) {
            abort(403);
        }

        if ($order->isPaid()) {
            return redirect()->route('payment.success', $order);
        }

        $request->validate([
            'action' => 'required|in:success,pending,failed',
            'payment_type' => 'nullable|string|max:50',
        ]);

        $paymentType = $request->payment_type ?? 'credit_card';
        $transactionId = $this->midtrans->generateSimulationTransactionId($order);

        match ($request->action) {
            'success' => $this->midtrans->markAsPaid($order, $paymentType, $transactionId),
            'pending' => $order->update([
                'payment_status' => 'pending',
                'midtrans_payment_type' => $paymentType,
                'midtrans_transaction_id' => $this->midtrans->isVirtualAccountType($paymentType)
                    ? $this->midtrans->generateSimulationVaNumber($order, $paymentType)
                    : $transactionId,
            ]),
            'failed' => $order->update([
                'payment_status' => 'failed',
                'midtrans_payment_type' => $paymentType,
            ]),
        };

        return match ($request->action) {
            'success' => redirect()->route('payment.success', $order),
            'pending' => redirect()->route('payment.pending', $order),
            'failed' => redirect()->route('payment.failed', $order),
        };
    }

    public function sync(Request $request, Order $order)
    {
        if ($this->midtrans->isConfigured()) {
            $order = $this->midtrans->syncOrderStatus($order);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'paid' => $order->isPaid(),
                'status' => $order->payment_status,
                'status_label' => $order->status_label,
                'redirect' => $order->isPaid()
                    ? route('payment.success', $order)
                    : route('payment.pending', $order),
            ]);
        }

        return $order->isPaid()
            ? redirect()->route('payment.success', $order)
            : redirect()->route('payment.pending', $order);
    }

    public function bank(Order $order)
    {
        return view('payment.bank', compact('order'));
    }

    public function success(Order $order)
    {
        if ($this->midtrans->isConfigured() && ! $order->isPaid()) {
            $order = $this->midtrans->syncOrderStatus($order);
        }

        return view('payment.success', compact('order'));
    }

    public function pending(Order $order)
    {
        if ($this->midtrans->isConfigured()) {
            $order = $this->midtrans->syncOrderStatus($order);

            if ($order->isPaid()) {
                return redirect()->route('payment.success', $order);
            }
        }

        return view('payment.pending', compact('order'));
    }

    public function failed(Order $order)
    {
        if ($this->midtrans->isConfigured()) {
            $order = $this->midtrans->syncOrderStatus($order);

            if ($order->isPaid()) {
                return redirect()->route('payment.success', $order);
            }
        }

        return view('payment.failed', compact('order'));
    }

    public function notification(Request $request)
    {
        try {
            $order = $this->midtrans->handleNotification($request->all());

            return response()->json(['message' => $order ? 'OK' : 'Ignored']);
        } catch (\Exception $e) {
            report($e);

            return response()->json(['message' => 'Error'], 500);
        }
    }

    public function finish(Request $request)
    {
        $order = Order::where('order_number', $request->query('order_id'))->first();

        if (! $order) {
            return redirect()->route('home');
        }

        if ($this->midtrans->isConfigured()) {
            $order = $this->midtrans->syncOrderStatus($order);
        }

        if ($order->isPaid()) {
            return redirect()->route('payment.success', $order);
        }

        return redirect()->route('payment.pending', $order);
    }

    public function unfinish(Request $request)
    {
        $order = Order::where('order_number', $request->query('order_id'))->first();

        if ($order) {
            if ($this->midtrans->isConfigured()) {
                $order = $this->midtrans->syncOrderStatus($order);
            }

            return $order->isPaid()
                ? redirect()->route('payment.success', $order)
                : redirect()->route('payment.pending', $order);
        }

        return redirect()->route('cart.index');
    }

    public function error(Request $request)
    {
        $order = Order::where('order_number', $request->query('order_id'))->first();

        if ($order) {
            if ($this->midtrans->isConfigured()) {
                $order = $this->midtrans->syncOrderStatus($order);
            }

            if ($order->isPaid()) {
                return redirect()->route('payment.success', $order);
            }

            return redirect()->route('payment.failed', $order);
        }

        return redirect()->route('cart.index')->with('error', 'Pembayaran dibatalkan.');
    }
}
