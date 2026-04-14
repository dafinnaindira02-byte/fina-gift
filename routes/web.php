<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route halaman utama (menggunakan index dari PackageController)
Route::get('/', [PackageController::class, 'index']);

// Semua route di bawah ini memerlukan login (middleware auth)
Route::middleware(['auth'])->group(function () {

    // Route untuk proses Pemesanan (Order)
    Route::get('/order/{id}', [OrderController::class, 'create']);
    Route::post('/order', [OrderController::class, 'store']);
    Route::get('/invoice/{id}', [OrderController::class, 'invoice']);

    // Route untuk area Admin
    Route::get('/admin', [AdminController::class, 'dashboard']);
    Route::get('/admin/create', [PackageController::class, 'create']);
    Route::post('/admin/store', [PackageController::class, 'store']);
    Route::get('/admin/orders', [AdminController::class, 'orders']);

});