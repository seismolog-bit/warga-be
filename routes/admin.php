<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\KitchenController;

// Semua rute di sini akan diawali dengan /admin dan nama admin.
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Khusus Super Admin
    Route::middleware(['role:Super Admin'])->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('tables', TableController::class);
        Route::resource('users', UserController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });

    // Kitchen & Admin Access
    Route::get('/kitchen', [KitchenController::class, 'index'])->name('kitchen.index');
    Route::post('/kitchen/{id}/status', [KitchenController::class, 'updateStatus'])->name('kitchen.status');

    // Transactions (Accessible by Kitchen & Admin)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{id}/complete', [TransactionController::class, 'complete'])->name('transactions.complete');
    Route::post('/transactions/{id}/cancel', [TransactionController::class, 'cancel'])->name('transactions.cancel');
    Route::delete('/payments/{id}', [TransactionController::class, 'deletePayment'])->name('payments.destroy');
    });

