<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\ServicesPageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DownloadController;

// ─── Public Pages ────────────────────────────────────────────
Route::get('/', [HomeController::class , 'index'])->name('home');
Route::get('/about', [HomeController::class , 'about'])->name('about');

// Shop
Route::get('/shop', [ProductController::class , 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ProductController::class , 'show'])->name('shop.show');

// Midtrans Payment Notification (server-to-server, must be public)
Route::post('/checkout/midtrans/notification', [CheckoutController::class , 'midtransNotification'])->name('checkout.midtrans-notification');

// Midtrans Redirect URLs (customer redirected here after payment)
Route::get('/checkout/midtrans/finish', [CheckoutController::class , 'midtransFinish'])->name('checkout.midtrans.finish');
Route::get('/checkout/midtrans/pending', [CheckoutController::class , 'midtransPending'])->name('checkout.midtrans.pending');
Route::get('/checkout/midtrans/error', [CheckoutController::class , 'midtransError'])->name('checkout.midtrans.error');

// Jasa / Services
Route::get('/services', [ServicesPageController::class , 'index'])->name('services.index');

// ─── Authenticated Routes ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class , 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class , 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class , 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class , 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout', [CheckoutController::class , 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class , 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class , 'success'])->name('checkout.success');
    Route::post('/checkout/{order}/upload-proof', [CheckoutController::class , 'uploadProof'])->name('checkout.upload-proof');

    // Orders
    Route::get('/orders', [OrderController::class , 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class , 'show'])->name('orders.show');

    // Download
    Route::get('/download/{token}', [DownloadController::class , 'download'])->name('download');

    // Service Request
    Route::get('/services/request', [ServiceRequestController::class , 'create'])->name('services.request.create');
    Route::post('/services/request', [ServiceRequestController::class , 'store'])->name('services.request.store');
    Route::get('/services/my-requests', [ServiceRequestController::class , 'myRequests'])->name('services.my-requests');

    // Reviews
    Route::post('/reviews', [ReviewController::class , 'store'])->name('reviews.store');
});

// Dashboard Fallback for Laravel Breeze
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ─── Admin Routes (in web.php for simplicity, protected by middleware) ───
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class , 'index'])->name('dashboard');

    // Products
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::delete('/products/{product}/files/{file}', [\App\Http\Controllers\Admin\ProductController::class , 'destroyFile'])->name('products.files.destroy');

    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Orders
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index', 'show']);
    Route::post('/orders/{order}/confirm', [\App\Http\Controllers\Admin\OrderController::class , 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/reject', [\App\Http\Controllers\Admin\OrderController::class , 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/send-downloads', [\App\Http\Controllers\Admin\OrderController::class , 'sendDownloads'])->name('orders.send-downloads');

    // Services
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);

    // Service Requests
    Route::resource('service-requests', \App\Http\Controllers\Admin\ServiceRequestController::class)->only(['index', 'show', 'update']);

    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'show']);
});

require __DIR__ . '/auth.php';
