<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisbarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;


// ===== ROUTE LOGIN =====
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

// ===== DEFAULT REDIRECT (PERBAIKAN) =====
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ===== ROUTE YANG BUTUH LOGIN =====
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==== Jenis Barang ====
    Route::get('/Jenis', [JenisbarangController::class, 'index'])->name('Jenisbarang.index');
    Route::get('/Jenis/tambah', [JenisbarangController::class, 'create'])->name('Jenisbarang.create');
    Route::post('/Jenis/simpan', [JenisbarangController::class, 'store'])->name('Jenisbarang.store');
    Route::get('/Jenis/edit{id}', [JenisbarangController::class, 'edit'])->name('Jenisbarang.edit');
    Route::post('/Jenis/update{id}', [JenisbarangController::class, 'update'])->name('Jenisbarang.update');
    Route::get('/Jenis/hapus{id}', [JenisbarangController::class, 'destroy'])->name('Jenisbarang.destroy');

    // ==== Penjualan ====
    Route::get('/Penjualan', [PenjualanController::class, 'index'])->name('Penjualan.index');
    Route::get('/Penjualan/tambah', [PenjualanController::class, 'create'])->name('Penjualan.create');
    Route::post('/Penjualan/simpan', [PenjualanController::class, 'store'])->name('Penjualan.store');
    Route::get('/Penjualan/edit{id}', [PenjualanController::class, 'edit'])->name('Penjualan.edit');
    Route::post('/Penjualan/update{id}', [PenjualanController::class, 'update'])->name('Penjualan.update');
    Route::get('/Penjualan/hapus{id}', [PenjualanController::class, 'destroy'])->name('Penjualan.destroy');
    Route::get('/Penjualan/cetak/{id}', [PenjualanController::class, 'cetak'])->name('Penjualan.cetak');


    // ==== Barang ====
    Route::get('/Barang', [BarangController::class, 'index'])->name('Barang.index');
    Route::get('/Barang/tambah', [BarangController::class, 'create'])->name('Barang.create');
    Route::post('/Barang/simpan', [BarangController::class, 'store'])->name('Barang.store');
    Route::get('/Barang/edit{id}', [BarangController::class, 'edit'])->name('Barang.edit');
    Route::post('/Barang/update{id}', [BarangController::class, 'update'])->name('Barang.update');
    Route::get('/Barang/hapus{id}', [BarangController::class, 'destroy'])->name('Barang.destroy');

    // ==== User ====
    Route::get('/User', [UserController::class, 'index'])->name('User.index');
    Route::get('/User/tambah', [UserController::class, 'create'])->name('User.create');
    Route::post('/User/simpan', [UserController::class, 'store'])->name('User.store');
    Route::get('/User/edit/{id}', [UserController::class, 'edit'])->name('User.edit');
    Route::post('/User/update/{id}', [UserController::class, 'update'])->name('User.update');
    Route::get('/User/hapus/{id}', [UserController::class, 'destroy'])->name('User.destroy');
    
});
