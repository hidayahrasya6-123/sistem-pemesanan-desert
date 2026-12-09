<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StoreRegistrationController;
use App\Http\Controllers\Admin\OwnerAccountController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProfileController;

/*
|--------------------------------------------------------------------------
| Halaman Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard Admin Utama
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Pendaftaran Toko
    Route::get('/pendaftaran-toko', [StoreRegistrationController::class, 'index'])
        ->name('registrations.index');

    // Detail Pendaftaran Toko
    Route::get('/pendaftaran-toko/{id}', [StoreRegistrationController::class, 'show'])
        ->name('registrations.show');

        // Menyetujui Pendaftaran Toko
Route::post('/pendaftaran-toko/{id}/setujui', [StoreRegistrationController::class, 'approve'])
    ->name('registrations.approve');

// Menolak Pendaftaran Toko
Route::post('/pendaftaran-toko/{id}/tolak', [StoreRegistrationController::class, 'reject'])
    ->name('registrations.reject');

    // Kelola Akun Pemilik Toko
Route::get('/akun-pemilik-toko', [OwnerAccountController::class, 'index'])
    ->name('owners.index');

// Detail Akun Pemilik Toko
Route::get('/akun-pemilik-toko/{id}', [OwnerAccountController::class, 'show'])
    ->name('owners.show');

// Aktifkan atau Nonaktifkan Akun
Route::post('/akun-pemilik-toko/{id}/status', [OwnerAccountController::class, 'toggleStatus'])
    ->name('owners.toggleStatus');

    // Kelola Data Toko
Route::get('/data-toko', [StoreController::class, 'index'])
    ->name('stores.index');

Route::get('/data-toko/{id}', [StoreController::class, 'show'])
    ->name('stores.show');

Route::put('/data-toko/{id}', [StoreController::class, 'update'])
    ->name('stores.update');

Route::delete('/data-toko/{id}', [StoreController::class, 'destroy'])
    ->name('stores.destroy');

    // Seluruh Pesanan
Route::get('/seluruh-pesanan', [OrderController::class, 'index'])
    ->name('orders.index');

Route::get('/seluruh-pesanan/{id}', [OrderController::class, 'show'])
    ->name('orders.show');

    
Route::get('/profil', [ProfileController::class, 'index'])
    ->name('profile.index');

Route::get('/profil/edit', [ProfileController::class, 'edit'])
    ->name('profile.edit');

Route::put('/profil', [ProfileController::class, 'update'])
    ->name('profile.update');

});

