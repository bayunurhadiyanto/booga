<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\ProductCategoryController;

/* =========================
   PUBLIC AREA (GUEST OK)
========================= */

/* HOME */
Route::get('/', [HomeController::class, 'index'])->name('home');

/* CATALOG & PRODUCT DETAIL */
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

/* ABOUT */
Route::get('/about', fn() => view('about'))->name('about');

/* =========================
   AUTH (GUEST ONLY)
========================= */

Route::middleware('guest')->group(function () {

    /* LOGIN */
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    /* REGISTER */
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

});

/* LOGOUT (AUTH ONLY) */
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/* =========================
   AUTHENTICATED USER AREA
========================= */

Route::middleware('auth')->group(function () {

    /* CART */
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/update/{itemId}/{change}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    /* CHECKOUT & ORDER */
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/order/process', [CartController::class, 'processOrder'])->name('order.process');

    /* ORDER SUCCESS */
    Route::get('/order/success/{order}', function ($orderId) {
        $order = \App\Models\Order::with('items.product')->findOrFail($orderId);
        abort_if($order->user_id !== auth()->id(), 403);
        return view('order.success', compact('order'));
    })->name('order.success');

    /* ORDER HISTORY */
    Route::get('/my-orders', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->get();
        return view('order.history', compact('orders'));
    })->name('order.history');

});

/* =========================
   ADMIN AREA
========================= */

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    /* DASHBOARD */
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');

    /* PRODUCT CRUD */
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    /* PRODUCT CATEGORIES */
    Route::get('/product-categories', [ProductCategoryController::class, 'index'])
        ->name('product-categories.index');
    Route::post('/product-categories', [ProductCategoryController::class, 'store'])
        ->name('product-categories.store');
    Route::delete('/product-categories/{category}', [ProductCategoryController::class, 'destroy'])
        ->name('product-categories.destroy');

});