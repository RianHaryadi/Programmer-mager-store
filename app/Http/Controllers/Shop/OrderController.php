<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pages.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load(['items.product', 'payment', 'downloads.productFile']);

        $reviewedProductIds = \App\Models\Review::where('user_id', auth()->id())
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->toArray();

        return view('pages.orders.show', compact('order', 'reviewedProductIds'));
    }
}
