<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ImportCsvController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PelangganController;

// LOGIN
Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// DASHBOARD MANAGER
Route::get('/manager/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('manager.dashboard');

// DASHBOARD KASIR
Route::get('/kasir/dashboard', [KasirController::class, 'index'])
    ->middleware('auth')
    ->name('kasir.dashboard');


// FITUR YANG MEMERLUKAN LOGIN
Route::middleware(['auth'])->group(function () {

    // DATA BAHAN
    Route::get('/manager/bahan', [BahanController::class, 'index'])
        ->name('manager.bahan.index');

    Route::get('/manager/bahan/{id_bahan}/edit', [BahanController::class, 'edit'])
        ->name('manager.bahan.edit');

    Route::put('/manager/bahan/{id_bahan}', [BahanController::class, 'update'])
        ->name('manager.bahan.update');

    Route::delete('/manager/bahan/{id_bahan}', [BahanController::class, 'destroy'])
        ->name('manager.bahan.destroy');

    Route::post('/manager/bahan/import-csv', [ImportCsvController::class, 'importBahan'])
        ->name('manager.bahan.import');


    // DATA MENU MANAGER
    Route::get('/manager/menu', [MenuController::class, 'index'])
        ->name('manager.menu.index');

    Route::post('/manager/menu', [MenuController::class, 'store'])
        ->name('manager.menu.store');

    Route::put('/manager/menu/{id_menu}', [MenuController::class, 'update'])
        ->name('manager.menu.update');

    Route::delete('/manager/menu/{id_menu}', [MenuController::class, 'destroy'])
        ->name('manager.menu.destroy');

    Route::post('/manager/menu/import-csv', [MenuController::class, 'importMenu'])
        ->name('manager.menu.import');


    // DAFTAR MENU KASIR
    Route::get('/kasir/menu', [MenuController::class, 'kasirIndex'])
        ->name('kasir.menu.index');


    // IMPORT RESEP
    Route::post('/manager/resep/import', [ResepController::class, 'importCsv'])
        ->name('manager.resep.import');


    // DATA PELANGGAN KASIR
    Route::get('/kasir/pelanggan', [PelangganController::class, 'index'])
        ->name('kasir.pelanggan.index');


    // RESET PASSWORD PELANGGAN
    Route::get('/kasir/reset-password-pelanggan', [PelangganController::class, 'resetPasswordIndex'])
        ->name('kasir.pelanggan.reset');

    Route::post('/kasir/reset-password-pelanggan/{id_pelanggan}', [PelangganController::class, 'resetPassword'])
        ->name('kasir.pelanggan.reset.process');


    // DATA RESEP
    Route::get('/manager/resep', [ResepController::class, 'index'])
        ->name('manager.resep.index');

    Route::post('/manager/resep', [ResepController::class, 'store'])
        ->name('manager.resep.store');

    Route::put('/manager/resep/{id_resep}', [ResepController::class, 'update'])
        ->name('manager.resep.update');

    Route::delete('/manager/resep/{id_resep}', [ResepController::class, 'destroy'])
        ->name('manager.resep.destroy');


    // STOK MASUK
    Route::get('/manager/stok-masuk', [StokMasukController::class, 'index'])
        ->name('manager.stok_masuk.index');

    Route::post('/manager/stok-masuk', [StokMasukController::class, 'store'])
        ->name('manager.stok_masuk.store');

    Route::put('/manager/stok-masuk/{id_stok_masuk}', [StokMasukController::class, 'update'])
        ->name('manager.stok_masuk.update');

    Route::delete('/manager/stok-masuk/{id_stok_masuk}', [StokMasukController::class, 'destroy'])
        ->name('manager.stok_masuk.destroy');


    // SUPPLIER API
    Route::post('/manager/supplier/ambil-harga', [SupplierController::class, 'ambilHarga'])
        ->name('manager.supplier.ambil_harga');


    // SISTEM PEMESANAN
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

    Route::put('/pesanan/{id_pesanan}/status', [PesananController::class, 'updateStatus'])
        ->name('pesanan.status');

    Route::put('/pesanan/{id_pesanan}/batal', [PesananController::class, 'batal'])
        ->name('pesanan.batal');

    // LIHAT STRUK PESANAN
    Route::get('/pesanan/{id_pesanan}/struk', [PesananController::class, 'lihatStruk'])
        ->name('pesanan.struk');


    // LAPORAN MANAGER
    Route::get('/manager/laporan', [LaporanController::class, 'index'])
        ->name('manager.laporan.index');

});


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
