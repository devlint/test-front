<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/api/sales-data', [DashboardController::class, 'getSalesData'])->name('api.sales.data');
