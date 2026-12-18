<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// ==========================================
// 1. RUTE AUTENTIKASI (Wireframe 1, 2, 3)
// ==========================================
Route::get('/', [AuthController::class, 'index'])->name('login.pilih');

Route::get('/login/admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::post('/login/admin', function (Illuminate\Http\Request $request) {
    return app(AuthController::class)->loginProcess($request, 'admin');
});

Route::get('/login/kasir', [AuthController::class, 'showLoginKasir'])->name('login.kasir');
Route::post('/login/kasir', function (Illuminate\Http\Request $request) {
    return app(AuthController::class)->loginProcess($request, 'kasir');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 2. RUTE ADMIN (Dilindungi Middleware Admin)
// ==========================================
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Modul Kelola Stok Bahan Baku (Wireframe 5 & Frame 15)
    Route::get('/stok', [App\Http\Controllers\BahanBakuController::class, 'index'])->name('stok.index');
    Route::get('/stok/tambah', [App\Http\Controllers\BahanBakuController::class, 'create'])->name('stok.create');
    Route::post('/stok/tambah', [App\Http\Controllers\BahanBakuController::class, 'store'])->name('stok.store');
    Route::get('/stok/{id}/edit', [App\Http\Controllers\BahanBakuController::class, 'edit'])->name('stok.edit');
    Route::post('/stok/{id}/update', [App\Http\Controllers\BahanBakuController::class, 'update'])->name('stok.update');

    // Modul Kelola Katalog Menu & Resep (Wireframe 6 & Frame 19)
    Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/tambah', [App\Http\Controllers\MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu/tambah', [App\Http\Controllers\MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit', [App\Http\Controllers\MenuController::class, 'edit'])->name('menu.edit');
    Route::post('/menu/{id}/update', [App\Http\Controllers\MenuController::class, 'update'])->name('menu.update');

    // Modul Laporan Transaksi (Frame 17 & Frame 18 + Ekspor Excel)
    Route::get('/laporan/export-excel', [App\Http\Controllers\LaporanController::class, 'exportExcel'])->name('laporan.export');
    Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');

    // Modul Kelola Akun Staf/Kasir (Wireframe 8 & Frame 16)
    Route::get('/akun', [App\Http\Controllers\AkunKasirController::class, 'index'])->name('akun.index');
    Route::get('/akun/tambah', [App\Http\Controllers\AkunKasirController::class, 'create'])->name('akun.create');
    Route::post('/akun/tambah', [App\Http\Controllers\AkunKasirController::class, 'store'])->name('akun.store');
    Route::get('/akun/{id}/edit', [App\Http\Controllers\AkunKasirController::class, 'edit'])->name('akun.edit');
    Route::post('/akun/{id}/update', [App\Http\Controllers\AkunKasirController::class, 'update'])->name('akun.update');
});

// ==========================================
// 3. RUTE KASIR (Dilindungi Middleware Kasir)
// ==========================================
Route::middleware(['role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    // Layar POS Utama
    Route::get('/pos', [App\Http\Controllers\PosController::class, 'index'])->name('pos');
    Route::post('/pos/checkout', [App\Http\Controllers\PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pembayaran/{id}', [App\Http\Controllers\PosController::class, 'ringkasanPembayaran'])->name('pembayaran');
    
    // Alur Pembayaran Tunai
    Route::get('/tunai/{id}', [App\Http\Controllers\PosController::class, 'pembayaranTunai'])->name('tunai');
    Route::post('/tunai/{id}', [App\Http\Controllers\PosController::class, 'prosesBayarTunai'])->name('tunai.proses');

    // Pembayaran QRIS Dinamis & Auto-Detect Status
    Route::get('/qris/{id}', [App\Http\Controllers\PosController::class, 'pembayaranQris'])->name('qris');
    Route::get('/qris/{id}/status', [App\Http\Controllers\PosController::class, 'cekStatusQris'])->name('qris.status');
    Route::post('/qris/{id}/konfirmasi', [App\Http\Controllers\PosController::class, 'konfirmasiBayarQris'])->name('qris.konfirmasi');

    // Cetak Struk & Pembatalan Biasa (Menunggu Pembayaran)
    Route::get('/struk/{id}', [App\Http\Controllers\PosController::class, 'cetakStruk'])->name('struk');
    Route::post('/transaksi/{id}/batal', [App\Http\Controllers\PosController::class, 'batalkanTransaksi'])->name('batal');

    // Riwayat Pesanan Kasir & Otorisasi PIN Admin (Wireframe 10 & 12)
    Route::get('/riwayat', [App\Http\Controllers\PosController::class, 'riwayatPesanan'])->name('riwayat');
    Route::post('/transaksi/{id}/batal-dengan-pin', [App\Http\Controllers\PosController::class, 'batalkanDenganPin'])->name('batal.pin');
});

// ==========================================
// 4. RUTE PUBLIK QRIS PELANGGAN (Tanpa Login Kasir)
// ==========================================
Route::get('/qris-pay/{kode}', [App\Http\Controllers\PosController::class, 'halamanBayarPelanggan'])->name('qris.pelanggan');
Route::post('/qris-pay/{kode}/bayar', [App\Http\Controllers\PosController::class, 'prosesBayarPelanggan'])->name('qris.pelanggan.proses');