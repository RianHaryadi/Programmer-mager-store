<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sales' => Order::whereIn('status', ['paid', 'confirmed', 'completed'])->sum('total'),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'pending_orders' => Order::whereIn('status', ['pending', 'paid'])->count(),
            'customers' => User::where('role', 'customer')->count(),
            'active_services' => ServiceRequest::whereIn('status', ['pending', 'reviewing', 'in_progress'])->count(),
        ];

        $latestOrders = Order::with('user', 'payment')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $latestServiceRequests = ServiceRequest::with('user', 'service')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestServiceRequests'));
    }
}
