<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthPelangganController;
use App\Http\Controllers\Api\MenuPelangganController;
use App\Http\Controllers\Api\PesananPelangganController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('pelanggan')->group(function () {

    Route::get('/menu', [MenuPelangganController::class, 'index']);

    // Registrasi dan login
    Route::post('/register', [AuthPelangganController::class, 'register']);
    Route::post('/login', [AuthPelangganController::class, 'login']);
    Route::post('/request-reset-password', [AuthPelangganController::class, 'requestResetPassword']);

    // Fitur yang membutuhkan autentikasi
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/change-password', [
            AuthPelangganController::class,
            'changePassword'
        ]);

        // Fitur yang membutuhkan password sudah diperbarui
        Route::middleware('wajib.ganti.password')->group(function () {

            Route::post('/logout', [
                AuthPelangganController::class,
                'logout'
            ]);

            // Membuat pesanan
            Route::post('/pesanan', [
                PesananPelangganController::class,
                'store'
            ]);

            // Melihat riwayat pesanan
            Route::get('/pesanan-saya', [
                PesananPelangganController::class,
                'index'
            ]);

        });
    });
});
