<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Petugas\ItemController;
use App\Http\Controllers\Petugas\BarangMasukController;
use App\Http\Controllers\Petugas\BarangKeluarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ADMIN ROUTES (Hanya Admin)
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('kategoris', KategoriController::class);
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export-stok', [LaporanController::class, 'exportStok'])->name('laporan.export-stok');
        Route::get('laporan/export-transaksi', [LaporanController::class, 'exportTransaksi'])->name('laporan.export-transaksi');
    });
    
    // PETUGAS ROUTES (Admin dan Petugas bisa akses)
    Route::middleware(['role:admin,petugas'])->prefix('petugas')->name('petugas.')->group(function () {
        Route::resource('items', ItemController::class);
        Route::resource('barang-masuk', BarangMasukController::class)->except(['edit', 'update']);
        Route::resource('barang-keluar', BarangKeluarController::class)->except(['edit', 'update']);
    });
});

require __DIR__.'/auth.php';