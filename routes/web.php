<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Publik (Papan Laporan Barang Aktif - Bisa diakses tanpa/dengan login)
Route::get('/', [ItemController::class, 'index'])->name('home');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

// 2. Route untuk User yang Sudah Login (Role: User)
Route::middleware(['auth', 'role:user'])->group(function () {
    // Dashboard & Riwayat Laporan User
    Route::get('/dashboard', [ItemController::class, 'myReports'])->name('dashboard');

    // Formulir Pelaporan Barang Hilang / Temuan
    Route::get('/items-create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::patch('/items/{item}/complete', [ItemController::class, 'markAsComplete'])->name('items.complete');

    // Sistem Klaim & Persetujuan Klaim oleh Pemilik Laporan
    Route::post('/items/{item}/claim', [ClaimController::class, 'store'])->name('claims.store');
    Route::patch('/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::patch('/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
});

// 3. Route Khusus Admin Kampus (Role: Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/items/{item}/approve', [AdminController::class, 'approveItem'])->name('items.approve');
    Route::patch('/items/{item}/reject', [AdminController::class, 'rejectItem'])->name('items.reject');
    Route::patch('/items/{item}/complete', [AdminController::class, 'completeItem'])->name('items.complete'); // <--- TAMBAHKAN BARIS INI
    Route::delete('/items/{item}', [AdminController::class, 'destroyItem'])->name('items.destroy');

    // Manajemen Kategori Barang
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
});

// Route Profil Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';