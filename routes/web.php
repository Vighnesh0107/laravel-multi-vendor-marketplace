<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [ProductController::class, 'index']);

Route::get('/login', function() {
    return "Please login";
})->name('login');

Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [CartController::class,'add']);
    Route::get('/cart', [CartController::class,'view']);
    Route::get('/checkout', [CheckoutController::class, 'show']);
    Route::post('/checkout', [CheckoutController::class, 'checkout']);
});

// Route::middleware(['auth','admin'])->group(function () {
//     Route::get('/admin/orders', [OrderController::class,'index']);
// });

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
});