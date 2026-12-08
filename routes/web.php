<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemilikToko\StoreRegistrationController;
use App\Http\Controllers\PemilikToko\ProductController;
use App\Http\Controllers\PemilikToko\CategoryController;
use App\Http\Controllers\PemilikToko\LoginController;

Route::get('/', function () {
    return view('welcome');
});

// Registrasi Pemilik Toko
Route::get('/registrasi-toko', [StoreRegistrationController::class, 'create'])
    ->name('pemilik.registrasi');

Route::post('/registrasi-toko', [StoreRegistrationController::class, 'store'])
    ->name('pemilik.registrasi.store');

    // ROUTE PRODUK DAN KATEGORI PEMILIK TOKO
Route::middleware(['auth'])->prefix('pemilik')->name('pemilik.')->group(function () {

    // Produk
    Route::resource('produk', ProductController::class)
        ->except(['show']);

    // Kategori
    Route::resource('kategori', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);

});

// ROUTE LOGIN PEMILIK TOKO
Route::get('/login-pemilik', [LoginController::class, 'create'])
    ->name('pemilik.login');

Route::post('/login-pemilik', [LoginController::class, 'store'])
    ->name('pemilik.login.store');

Route::post('/logout-pemilik', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('pemilik.logout');