<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// 🏠 Home page (public)
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// 🔍 Search page (public)
Route::get('/search', [ProductController::class, 'search'])->name('search');

// 🔐 Protected routes (ต้องล็อกอิน)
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

    // 🛒 Cart (Test)
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
});

// Auth routes (register, login, etc.)
require __DIR__.'/auth.php';
