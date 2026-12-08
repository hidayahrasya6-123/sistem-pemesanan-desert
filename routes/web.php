<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StoreRegistrationController;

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
});

