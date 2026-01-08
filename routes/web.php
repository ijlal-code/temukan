<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BerkasController;

Route::get('/', [BerkasController::class, 'index'])->name('home');
Route::post('/store', [BerkasController::class, 'store'])->name('store');

// Halaman Scan
Route::get('/scan', [BerkasController::class, 'scanPage'])->name('scan');
// API Cek Data (Menggunakan POST agar aman)
Route::post('/check-qr', [BerkasController::class, 'checkQr'])->name('check.qr');