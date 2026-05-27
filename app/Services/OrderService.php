<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createFromCart(Cart $cart, array $data): Order
    {
        return DB::transaction(function () use ($cart, $data) {
            $items = $cart->items()->with('product')->get();
            $subtotal = $items->sum(fn($i) => $i->price * $i->quantity);

            $order = Order::create([
                'user_id' => $cart->user_id,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity,
                ]);
            }

            // Create pending payment record
            Payment::create([
                'order_id'        => $order->id,
                'payment_method'  => 'midtrans_snap',
                'payment_gateway' => 'midtrans',
                'amount'          => $subtotal,
                'status'          => 'pending',
            ]);

            // Clear cart
            $cart->items()->delete();

            return $order;
        });
    }

    public function uploadProof(Order $order, string $filePath): void
    {
        $order->payment()->update([
            'proof_file' => $filePath,
            'paid_at' => now(),
        ]);

        $order->update(['status' => 'paid']);
    }

    public function confirmPayment(Order $order, ?int $adminId = null): void
    {
        DB::transaction(function () use ($order, $adminId) {
            $order->payment()->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'confirmed_by' => $adminId,
            ]);

            $order->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            // Update product sales count
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('total_sales');
                }
            }
        });
    }

    public function rejectPayment(Order $order, string $reason): void
    {
        $order->payment()->update([
            'status' => 'rejected',
            'rejected_reason' => $reason,
        ]);

        $order->update(['status' => 'pending']);
    }
}
