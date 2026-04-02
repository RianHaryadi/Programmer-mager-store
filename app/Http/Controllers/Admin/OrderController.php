<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DownloadService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private
        OrderService $orderService, private
        DownloadService $downloadService
        )
    {
    }

    public function index(Request $request)
    {
        $query = Order::with('user', 'payment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                ->orWhereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment', 'downloads']);
        return view('admin.orders.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        if ($order->status !== 'paid' && $order->status !== 'pending') {
            return back()->with('error', 'Hanya order dengan status "Pending" atau "Sudah Dibayar" yang dapat dikonfirmasi.');
        }

        $this->orderService->confirmPayment($order, auth()->id());
        $this->downloadService->generateTokensForOrder($order);

        // TODO: Send Email Notification to Customer

        return back()->with('success', 'Pembayaran dikonfirmasi. Link download telah diaktifkan untuk customer.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        if ($order->status !== 'paid' && $order->status !== 'pending') {
            return back()->with('error', 'Status order saat ini tidak dapat ditolak.');
        }

        $this->orderService->rejectPayment($order, $request->reason);

        // TODO: Send Email Notification

        return back()->with('success', 'Pembayaran ditolak. Customer diminta mengunggah ulang bukti bayar.');
    }

    public function sendDownloads(Order $order)
    {
        if (!$order->isDownloadable()) {
            return back()->with('error', 'Order belum selesai/dikonfirmasi.');
        }

        $this->downloadService->generateTokensForOrder($order);

        // TODO: Resend email with download links

        return back()->with('success', 'Link download berhasil di-generate / dikirim ulang ke customer.');
    }
}
