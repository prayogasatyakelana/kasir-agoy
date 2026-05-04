<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Kasir routes
    Route::get('/kasir', [PosController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/checkout', [PosController::class, 'checkout'])->name('kasir.checkout');
    
    // Transaksi routes
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('users', UserController::class);
    });
});
