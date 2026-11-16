<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth');

// Dashboard berdasarkan role
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->role === 'manajer') {
            return redirect('/manajer/dashboard');
        }

        return redirect('/kasir/dashboard');
    })->name('dashboard');

    // Khusus Manajer
    Route::middleware('role:manajer')->group(function () {

        Route::get('/manajer/dashboard', function () {
            return 'Dashboard Manajer - Akses berhasil.';
        })->name('manajer.dashboard');

        // CRUD Bahan Baku
        Route::resource('ingredients', IngredientController::class);

        // CRUD Menu
        Route::resource('menus', MenuController::class);

    });

    // Khusus Kasir
    Route::middleware('role:kasir')->group(function () {

        Route::get('/kasir/dashboard', function () {
            return 'Dashboard Kasir - Akses berhasil.';
        })->name('kasir.dashboard');

    });

});
