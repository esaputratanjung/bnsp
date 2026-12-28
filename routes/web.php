<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Semua pengguna yang sudah masuk
Route::middleware('auth')->group(function () {
    Route::get('/', CatalogController::class)->name('catalog');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Khusus petugas
Route::middleware(['auth', 'can:manage-loans'])->group(function () {
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/peminjaman/baru', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');
    Route::patch('/peminjaman/{loan}/kembali', [LoanController::class, 'giveBack'])->name('loans.give-back');
});
