<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\DuitkuService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderService  $orderService,
        private DuitkuService $duitkuService,
    ) {}

    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return view('pages.checkout', compact('cart'));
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

        // Determine payment method (default to virtual account)
        $paymentMethod = $data['payment_method'] ?? 'VA';

        try {
            // Call Duitku Sandbox to create payment invoice
            $response = $this->duitkuService->createInvoice($order, $paymentMethod);

            // Store Duitku reference & payment URL on the payment record
            $order->payment()->update([
                'payment_method'      => $paymentMethod,
                'duitku_reference'    => $response['reference']      ?? null,
                'duitku_payment_url'  => $response['paymentUrl']     ?? null,
            ]);

            // Redirect user to Duitku hosted payment page
            if (!empty($response['paymentUrl'])) {
                return redirect()->away($response['paymentUrl']);
            }

            // Fallback: go to success page if URL is missing
            return redirect()->route('checkout.success', $order->id)
                ->with('info', 'Order dibuat. Silakan selesaikan pembayaran.');
        } catch (\Throwable $e) {
            Log::error('Duitku createInvoice exception', ['message' => $e->getMessage()]);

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
     * Duitku payment callback — called by Duitku server (not user).
     * Mark order as paid when Duitku confirms the transaction.
     */
    public function duitkuCallback(Request $request)
    {
        $data = $request->all();
        Log::info('Duitku callback received', $data);

        if (!$this->duitkuService->verifyCallback($data)) {
            Log::warning('Duitku callback signature mismatch', $data);
            return response()->json(['status' => 'invalid signature'], 403);
        }

        $merchantOrderId = $data['merchantOrderId'] ?? null;
        $resultCode      = $data['resultCode'] ?? null;

        if (!$merchantOrderId) {
            return response()->json(['status' => 'bad request'], 400);
        }

        $order = Order::where('order_number', $merchantOrderId)->with('payment')->first();

        if (!$order) {
            return response()->json(['status' => 'order not found'], 404);
        }

        // resultCode '00' = success
        if ($resultCode === '00' && $order->status === 'pending') {
            $order->payment()->update([
                'status'  => 'confirmed',
                'paid_at' => now(),
                'duitku_reference' => $data['reference'] ?? $order->payment?->duitku_reference,
            ]);

            $order->update(['status' => 'paid', 'confirmed_at' => now()]);
        }

        return response()->json(['status' => 'ok']);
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
