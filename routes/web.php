<?php

use App\Http\Controllers\Admin\KategoriMenuController;
use App\Http\Controllers\Admin\MejaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\SubKategoriMenuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kasir\PapanMejaController;
use App\Http\Controllers\Kasir\PesananController as KasirPesananController;
use App\Http\Controllers\Kasir\RiwayatController as KasirRiwayatController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pelanggan\PemesananController;
use App\Http\Controllers\RiwayatTransaksiController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

/* ---------------------------------------------------------------------------
 | Autentikasi (admin, kasir)
 * ------------------------------------------------------------------------ */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/* ---------------------------------------------------------------------------
 | Pelanggan: tanpa login, masuk lewat QR Code di meja  ->  /m/{token}
 * ------------------------------------------------------------------------ */
Route::prefix('m/{token}')->name('pelanggan.')->controller(PemesananController::class)->group(function () {
    Route::get('/', 'menu')->name('menu');
    Route::get('/pesanan', 'pesanan')->name('pesanan');
    Route::post('/pesanan', 'simpan')->middleware('throttle:20,1')->name('simpan');
    Route::get('/riwayat', 'riwayat')->name('riwayat');
    Route::get('/status/{kode}', 'status')->name('status');
    Route::get('/status/{kode}/data', 'statusData')->name('status.data');
    Route::post('/status/{kode}/batal', 'batal')->name('batal');
});

/* ---------------------------------------------------------------------------
 | Area internal (wajib login)
 * ------------------------------------------------------------------------ */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Struk dapat dibuka kasir dan admin (cetak ulang)
    Route::get('/struk/{pesanan}', [StrukController::class, 'struk'])->name('struk');

    // Admin: laporan, riwayat transaksi, dan kelola data master
    Route::middleware('role:admin')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

        Route::get('/riwayat-transaksi', [RiwayatTransaksiController::class, 'index'])->name('riwayat-transaksi.index');
        Route::get('/riwayat-transaksi/{transaksi}', [RiwayatTransaksiController::class, 'show'])->name('riwayat-transaksi.show');

        Route::get('/meja/{meja}/qr', [MejaController::class, 'qr'])->name('meja.qr');

        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->except(['show']);
        Route::resource('meja', MejaController::class)->except(['show']);
        Route::resource('menu', MenuController::class)->except(['show']);
        Route::resource('kategori-menu', KategoriMenuController::class)->parameters(['kategori-menu' => 'kategori'])->except(['show']);
        Route::resource('sub-kategori-menu', SubKategoriMenuController::class)->parameters(['sub-kategori-menu' => 'sub'])->except(['show']);
    });

    // Kasir
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/meja', [PapanMejaController::class, 'index'])->name('meja');

        Route::get('/pesanan', [KasirPesananController::class, 'index'])->name('pesanan.index');
        Route::post('/pesanan/{pesanan}/proses', [KasirPesananController::class, 'proses'])->name('pesanan.proses');
        Route::post('/pesanan/{pesanan}/batal', [KasirPesananController::class, 'batal'])->name('pesanan.batal');
        Route::post('/pesanan/{pesanan}/bayar', [KasirPesananController::class, 'bayar'])->name('pesanan.bayar');

        Route::get('/transaksi/baru', [TransaksiController::class, 'baru'])->name('transaksi.baru');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

        Route::get('/riwayat', [KasirRiwayatController::class, 'index'])->name('riwayat');
    });
});
