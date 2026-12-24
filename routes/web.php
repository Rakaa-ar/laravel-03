<?php

use App\Http\Controllers\AuthSosialiteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterOtpController;

Route::get('/', function () {
    return view('welcome');
});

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
