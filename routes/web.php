<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\CategoryController;


Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::resource('/categories', CategoryController::class);

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('/products', ProductController::class);
    Route::get('/products/{id}/detail', [ProductController::class, 'show']);

    Route::resource('/transactions', TransactionController::class);
    Route::get('/transactions/{invoice_code}', [TransactionController::class, 'show']);
    Route::get('/transactions/print/{invoiceCode}', [TransactionController::class, 'print']);

    Route::resource('/stocks', StockController::class);

    Route::get('/laporan/harian', [ReportController::class, 'harian']);
    Route::get('/laporan/bulanan', [ReportController::class, 'bulanan']);
    Route::get('/laporan/keuangan', [TransactionController::class, 'laporanKeuntungan']);



});
