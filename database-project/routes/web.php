<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductKeyController as AdminProductKeyController;
use Illuminate\Support\Facades\Route;


// 🏠 Home page (public)
Route::get('/', [ProductController::class, 'index'])->name('home');

// 🔍 Search page (public)
Route::get('/search', [ProductController::class, 'search'])->name('search');

// หน้าแสดงรายละเอียดสินค้า
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// 🛠 Admin Routes (เฉพาะ admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // ==================== PRODUCTS MANAGEMENT ====================
    Route::prefix('products')->name('products.')->group(function () {
        // Main CRUD
        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminProductController::class, 'destroy'])->name('destroy');
        
        // Additional Product Actions
        Route::delete('/bulk-destroy', [AdminProductController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::get('/export', [AdminProductController::class, 'export'])->name('export');
        Route::get('/statistics', [AdminProductController::class, 'statistics'])->name('statistics');
    });
    
    // ==================== PRODUCT KEYS MANAGEMENT ====================
    Route::prefix('product-keys')->name('product-keys.')->group(function () {
        Route::get('/{productId}', [AdminProductKeyController::class, 'index'])->name('index');
        Route::post('/{productId}', [AdminProductKeyController::class, 'store'])->name('store');
        Route::delete('/{id}', [AdminProductKeyController::class, 'destroy'])->name('destroy');
        Route::post('/{productId}/generate', [AdminProductKeyController::class, 'generateKeys'])->name('generate');
        Route::get('/{productId}/export', [AdminProductKeyController::class, 'export'])->name('export');
    });
    
    // ==================== USERS MANAGEMENT ====================
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('create');
        Route::post('/', [AdminUserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminUserController::class, 'update'])->name('update');
        Route::patch('/{id}/role', [AdminUserController::class, 'updateRole'])->name('updateRole');
        Route::delete('/{id}', [AdminUserController::class, 'destroy'])->name('destroy');
    });
    
   // ==================== ORDERS MANAGEMENT ====================
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/create', [AdminOrderController::class, 'create'])->name('create');
        Route::post('/', [AdminOrderController::class, 'store'])->name('store');        
        Route::get('/{id}', [AdminOrderController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminOrderController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [AdminOrderController::class, 'update'])->name('update');
        Route::patch('/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [AdminOrderController::class, 'destroy'])->name('destroy');
    });
});

// 🔐 Authenticated User Routes
Route::middleware('auth')->group(function () {
    // 👤 Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 📸 Profile Photo Upload
    Route::patch('/profile/photo/update', [UserController::class, 'updateProfilePhoto'])->name('profile.photo.update');
    Route::get('/profile/photo/{filename}', [UserController::class, 'showProfilePhoto'])->where('filename', '.*')->name('user.photo');

    // 🛍️ Products (Test)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    
    // Order
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
   
    // 🛒 Cart
    Route::get('/cart', [CartController::class, 'showCart'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/increase/{id}', [CartController::class, 'increaseQuantity'])->name('cart.increase');
    Route::get('/cart/decrease/{id}', [CartController::class, 'decreaseQuantity'])->name('cart.decrease');
    
    // checkout
     Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order/{id}', [CheckoutController::class, 'show'])->name('order.detail');
    
    // Payment Method Routes
    Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-method.store');
    Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment-method.delete');
});


// Auth routes (register, login, etc.)
require __DIR__.'/auth.php';

// Search bar routes
Route::get('/search', [ProductController::class, 'search'])->name('search');