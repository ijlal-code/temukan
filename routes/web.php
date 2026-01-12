<?php

use App\Http\Controllers\BerkasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerkasController::class, 'index'])->name('home');
Route::post('/store', [BerkasController::class, 'store'])->name('store');
Route::post('/check-qr', [BerkasController::class, 'checkQR'])->name('check.qr');
Route::get('/scan', [BerkasController::class, 'scan'])->name('scan');

// Rute tambahan untuk Edit dan Hapus
Route::put('/berkas/{id}', [BerkasController::class, 'update'])->name('update');
Route::delete('/berkas/{id}', [BerkasController::class, 'destroy'])->name('destroy');