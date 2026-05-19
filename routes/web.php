<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Public & Customer QR Order
Route::get('/', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/signin', [AuthController::class, 'showSignin'])->middleware('guest')->name('signin');
Route::post('/signin', [AuthController::class, 'login'])->middleware('guest')->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/pos', [CustomerController::class, 'index'])->name('customer.order');
Route::post('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');
Route::post('/midtrans/callback', [CustomerController::class, 'callback'])->name('midtrans.callback');
Route::get('/order-success/{id}', [CustomerController::class, 'success'])->name('customer.success');

Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');
