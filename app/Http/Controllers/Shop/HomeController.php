<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->with('category')
            ->orderByDesc('total_sales')->take(8)->get();

        $categories = Category::where('is_active', true)
            ->withCount(['activeProducts'])
            ->orderBy('sort_order')->take(6)->get();

        $services = Service::where('is_active', true)->orderBy('sort_order')->get();

        $latestReviews = Review::where('is_approved', true)
            ->with(['user', 'product'])
            ->orderByDesc('created_at')->take(6)->get();

        $stats = [
            'total_products' => Product::active()->count(),
            'total_customers' => \App\Models\User::where('role', 'customer')->count(),
            'total_orders' => \App\Models\Order::where('status', 'completed')->count(),
            'avg_rating' => round(Review::where('is_approved', true)->avg('rating'), 1) ?: 5.0,
        ];

        return view('pages.home', compact('featuredProducts', 'categories', 'services', 'latestReviews', 'stats'));
    }

    public function about()
    {
        return view('pages.about');
    }
}
