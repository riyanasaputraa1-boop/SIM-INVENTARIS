<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Transaksi Stok bisa diakses User & Admin
    Route::resource('stocks', \App\Http\Controllers\StockController::class)->only(['index', 'create', 'store']);

    // Laporan Inventaris
    Route::get('/laporan', [\App\Http\Controllers\ReportController::class, 'index'])->name('laporan.index');
});

Route::middleware(['auth', 'checkrole:admin'])->group(function () {
    // Menu Kategori
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    
    // Manajemen Barang
    Route::resource('items', \App\Http\Controllers\ItemController::class);

    // Manajemen User
    Route::resource('users', \App\Http\Controllers\UserController::class);
});

require __DIR__.'/auth.php';
