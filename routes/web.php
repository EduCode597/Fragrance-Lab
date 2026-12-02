<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('storefront.home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('storefront.shop');
Route::get('/api/search', [StorefrontController::class, 'search'])->name('storefront.search');
Route::get('/cart', [StorefrontController::class, 'cart'])->name('storefront.cart');
Route::get('/about', [StorefrontController::class, 'about'])->name('storefront.about');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/orders/{order:order_number}/confirmation', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');
