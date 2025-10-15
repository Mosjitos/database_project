<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductKeyController as AdminProductKeyController;
use Illuminate\Support\Facades\Route;

// 🏠 Home page (public)
Route::get('/', function () {
    return view('home');
})->name('home');

// 🔍 Search page (public)
Route::get('/search', [ProductController::class, 'search'])->name('search');

// 🛠 Admin Routes (เฉพาะ admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products');
    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
    
    // Product Keys
    Route::get('/products/{productId}/keys', [AdminProductKeyController::class, 'index'])->name('admin.product-keys.index');
    Route::post('/products/{productId}/keys', [AdminProductKeyController::class, 'store'])->name('admin.product-keys.store');
    Route::delete('/product-keys/{id}', [AdminProductKeyController::class, 'destroy'])->name('admin.product-keys.destroy');
    Route::get('/products/{productId}/keys/export', [AdminProductKeyController::class, 'export'])->name('admin.product-keys.export');
    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::patch('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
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

    // 🛒 Cart
    Route::get('/cart', [CartController::class, 'showCart'])->name('cart.index');
    Route::get('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/increase/{id}', [CartController::class, 'increaseQuantity'])->name('cart.increase');
    Route::get('/cart/decrease/{id}', [CartController::class, 'decreaseQuantity'])->name('cart.decrease');
});

// Auth routes (register, login, etc.)
require __DIR__.'/auth.php';
