<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Storefront Homepage (Catalog)
Route::get('/', [ProductController::class, 'index'])->name('home');

// Inventory Manager Dashboard Table
Route::get('/manage', [ProductController::class, 'manage'])->name('products.manage');

// Full Product CRUD Resource Routes
Route::resource('products', ProductController::class);

// Bonus: Session Shopping Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
