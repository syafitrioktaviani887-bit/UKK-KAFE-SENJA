<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanController;

    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);

    Route::post('/login',[AuthController::class, 'login'])->name('login.process');
    

    Route::get('/manager/dashboard', function () {
        abort_unless(auth()->user()->role === 'manager', 403);
        return view('manager.dashboard');
    })->middleware('auth')->name('manager.dashboard');


    Route::get('/kasir/dashboard', function () {
        abort_unless(auth()->user()->role === 'kasir', 403);
        return view('kasir.dashboard');
        })->middleware('auth')->name('kasir.dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/manager/bahan', [BahanController::class, 'index'])->name('manager.bahan.index');
    Route::post('/manager/bahan', [BahanController::class, 'store'])->name('manager.bahan.store');
    Route::put('/manager/bahan/{id_bahan}', [BahanController::class, 'update'])->name('manager.bahan.update');
    Route::delete('/manager/bahan/{id_bahan}', [BahanController::class, 'destroy'])->name('manager.bahan.destroy');
    });

Route::post('/logout', [AuthController::class, 'logout'])  
->middleware('auth')
->name('logout');