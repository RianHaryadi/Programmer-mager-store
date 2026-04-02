<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderService    $orderService,
        private MidtransService $midtransService,
    ) {}

    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return view('pages.checkout', [
            'cart'      => $cart,
            'clientKey' => $this->midtransService->getClientKey(),
            'snapJsUrl' => $this->midtransService->getSnapJsUrl(),
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $data = $request->validated();

        // Create order (payment record is created inside OrderService)
        $order = $this->orderService->createFromCart($cart, $data);

        // Update payment gateway to midtrans
        $order->payment()->update([
            'payment_gateway' => 'midtrans',
        ]);

        try {
            // Create Midtrans Snap transaction
            $snapResponse = $this->midtransService->createSnapTransaction($order);

            // Store Midtrans Snap token & redirect URL on the payment record
            $order->payment()->update([
                'midtrans_snap_token'   => $snapResponse['token'],
                'midtrans_redirect_url' => $snapResponse['redirect_url'],
            ]);

            // Return JSON for AJAX (Snap.js popup) or redirect for fallback
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'snap_token'   => $snapResponse['token'],
                    'redirect_url' => $snapResponse['redirect_url'],
                    'order_id'     => $order->id,
                ]);
            }

            // Fallback: redirect to Midtrans hosted payment page
            return redirect()->away($snapResponse['redirect_url']);

        } catch (\Throwable $e) {
            Log::error('Midtrans createSnapTransaction exception', ['message' => $e->getMessage()]);

            return redirect()->route('checkout.success', $order->id)
                ->with('info', 'Order berhasil dibuat. Hubungi support jika mengalami kendala pembayaran.');
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'payment']);

        return view('pages.checkout_success', compact('order'));
    }

    /**
     * Midtrans Payment Notification — called by Midtrans server (server-to-server).
     * This is the most reliable way to update payment status.
     */
    public function midtransNotification(Request $request)
    {
        $notification = json_decode($request->getContent(), true);
        Log::info('Midtrans notification received', $notification ?? []);

        if (!$notification) {
            return response()->json(['status' => 'bad request'], 400);
        }

        // Verify signature
        if (!$this->midtransService->verifyNotification($notification)) {
            Log::warning('Midtrans notification signature mismatch', $notification);
            return response()->json(['status' => 'invalid signature'], 403);
        }

        $orderId           = $notification['order_id'] ?? null;
        $transactionStatus = $notification['transaction_status'] ?? '';
        $fraudStatus       = $notification['fraud_status'] ?? 'accept';
        $paymentType       = $notification['payment_type'] ?? '';
        $transactionId     = $notification['transaction_id'] ?? '';

        if (!$orderId) {
            return response()->json(['status' => 'bad request'], 400);
        }

        $order = Order::where('order_number', $orderId)->with('payment')->first();

        if (!$order) {
            Log::warning('Midtrans notification: order not found', ['order_id' => $orderId]);
            return response()->json(['status' => 'order not found'], 404);
        }

        // Update payment type and transaction id
        $order->payment()->update([
            'midtrans_payment_type'   => $paymentType,
            'midtrans_transaction_id' => $transactionId,
        ]);

        // Handle based on transaction status
        if ($this->midtransService->isPaid($notification)) {
            // Payment successful
            if (in_array($order->status, ['pending'])) {
                $order->payment()->update([
                    'status'  => 'confirmed',
                    'paid_at' => now(),
                ]);
                $order->update(['status' => 'paid', 'confirmed_at' => now()]);
                Log::info('Midtrans: order marked as paid', ['order' => $orderId]);
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            // Payment failed/expired
            if ($order->status === 'pending') {
                $order->payment()->update([
                    'status' => 'rejected',
                    'rejected_reason' => 'Midtrans: ' . $transactionStatus,
                ]);
                $order->update(['status' => 'cancelled']);
                Log::info('Midtrans: order cancelled', ['order' => $orderId, 'reason' => $transactionStatus]);
            }
        } elseif ($transactionStatus === 'pending') {
            Log::info('Midtrans: payment still pending', ['order' => $orderId]);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Midtrans finish redirect — customer sent here after successful payment.
     * Also verifies transaction status via API in case notification hasn't arrived yet.
     */
    public function midtransFinish(Request $request)
    {
        $orderNumber = $request->get('order_id');
        $order = Order::where('order_number', $orderNumber)
            ->with('payment')
            ->first();

        if ($order && $order->user_id === auth()->id()) {
            // Pull latest transaction status from Midtrans API
            $this->syncTransactionStatus($order);
            $order->refresh();

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Pembayaran berhasil! Terima kasih.');
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pembayaran berhasil diproses.');
    }

    /**
     * Midtrans pending redirect — customer sent here when payment is pending.
     */
    public function midtransPending(Request $request)
    {
        $orderNumber = $request->get('order_id');
        $order = Order::where('order_number', $orderNumber)
            ->with('payment')
            ->first();

        if ($order && $order->user_id === auth()->id()) {
            $this->syncTransactionStatus($order);
            $order->refresh();

            return redirect()->route('checkout.success', $order->id)
                ->with('info', 'Pembayaran sedang diproses. Silakan selesaikan pembayaran Anda.');
        }

        return redirect()->route('orders.index')
            ->with('info', 'Pembayaran sedang diproses.');
    }

    /**
     * Midtrans error redirect — customer sent here on payment error.
     */
    public function midtransError(Request $request)
    {
        $orderNumber = $request->get('order_id');
        $order = Order::where('order_number', $orderNumber)
            ->with('payment')
            ->first();

        if ($order && $order->user_id === auth()->id()) {
            $this->syncTransactionStatus($order);
            $order->refresh();

            return redirect()->route('checkout.success', $order->id)
                ->with('error', 'Pembayaran gagal. Silakan coba lagi atau hubungi support.');
        }

        return redirect()->route('orders.index')
            ->with('error', 'Pembayaran gagal.');
    }

    /**
     * Pull transaction status from Midtrans API and update order/payment accordingly.
     * Used as fallback when server-to-server notification is unavailable (e.g. localhost).
     */
    private function syncTransactionStatus(Order $order): void
    {
        try {
            $status = $this->midtransService->getTransactionStatus($order->order_number);

            if (empty($status['transaction_status'])) {
                return;
            }

            $transactionStatus = $status['transaction_status'];
            $fraudStatus       = $status['fraud_status'] ?? 'accept';
            $paymentType       = $status['payment_type'] ?? '';
            $transactionId     = $status['transaction_id'] ?? '';

            // Update payment metadata
            $order->payment()->update([
                'midtrans_payment_type'   => $paymentType,
                'midtrans_transaction_id' => $transactionId,
            ]);

            if ($this->midtransService->isPaid($status)) {
                // Payment confirmed
                if (in_array($order->status, ['pending'])) {
                    $order->payment()->update([
                        'status'  => 'confirmed',
                        'paid_at' => now(),
                    ]);
                    $order->update(['status' => 'paid', 'confirmed_at' => now()]);
                    Log::info('Midtrans: order paid via status sync', ['order' => $order->order_number]);
                }
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                if ($order->status === 'pending') {
                    $order->payment()->update([
                        'status'          => 'rejected',
                        'rejected_reason' => 'Midtrans: ' . $transactionStatus,
                    ]);
                    $order->update(['status' => 'cancelled']);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Midtrans syncTransactionStatus failed', ['error' => $e->getMessage(), 'order' => $order->order_number]);
        }
    }

    /**
     * Legacy upload-proof route — kept for backwards-compat.
     */
    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order ini sudah tidak bisa menerima pembayaran baru.');
        }

        $request->validate([
            'proof_file' => 'required|image|max:2048',
        ]);

        $path = $request->file('proof_file')->store('payments', 'public');
        $this->orderService->uploadProof($order, $path);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan segera memproses order Anda.');
    }
}
