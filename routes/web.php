<?php

use App\Http\Controllers\AuthSosialiteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterOtpController;

Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('product/{slug}', [StoreController::class, 'show'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{variantId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{variantId}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware('auth')->group( function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order:order_number}', [CheckoutController::class, 'show'])->name('order.show');

    Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders.index');
});
Route::post('/midtrans/callback', [CheckoutController::class, 'callback'])->name('midtrans.callback');




Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [AuthSosialiteController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthSosialiteController::class, 'callback'])->name('google.callback');

    Route::get('/register/otp', [RegisterOtpController::class, 'show'])->name('register.otp');
    Route::post('/register/otp', [RegisterOtpController::class, 'verify'])->name('register.otp.verify');
    Route::post('/register/otp/resend', [RegisterOtpController::class, 'resend'])->name('register.otp.resend');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
