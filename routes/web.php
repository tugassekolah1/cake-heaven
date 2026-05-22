<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page
Route::get('/', function () {
    $products = \App\Models\Product::all(); 
    return view('landing', compact('products'));
})->name('landing');

// 2. Sistem Keranjang & Checkout
Route::get('/cart/data', [CartController::class, 'data'])->name('cart.data');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/checkout/direct/{id}', [CheckoutController::class, 'direct'])->name('checkout.direct');
Route::get('/checkout', [CheckoutController::class, 'form'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

// 3. Success Page
Route::get('/order/success/{order}', function ($orderId) {
    $order = \App\Models\Order::with('items')->findOrFail($orderId);
    return view('order.success', compact('order'));
})->name('order.success');

// 4. Group Auth (Breeze Dashboard & Admin Orders)
Route::middleware(['auth'])->group(function () {
    // Balikin Dashboard Breeze ke /dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('orders', AdminOrderController::class)->only(['index', 'edit', 'update']);
    });
});

// 5. Breeze Auth Routes (JANGAN taruh kode 'public const' di sini!)
require __DIR__.'/auth.php';