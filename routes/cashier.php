<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;

Route::middleware(['auth'])->group(function () {
    Route::get('/pos-kasir', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos-kasir', [POSController::class, 'store'])->name('pos.store');
    Route::post('/pos-payment', [POSController::class, 'processPayment'])->name('pos.payment');
});
