
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StoreRegistrationController;
use App\Http\Controllers\Admin\OwnerAccountController;
use App\Http\Controllers\Admin\StoreController;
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
| Halaman Admin Utama
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pendaftaran Toko
        Route::get('/pendaftaran-toko', [StoreRegistrationController::class, 'index'])
            ->name('registrations.index');

        Route::get('/pendaftaran-toko/{id}', [StoreRegistrationController::class, 'show'])
            ->name('registrations.show');

        Route::post('/pendaftaran-toko/{id}/setujui', [StoreRegistrationController::class, 'approve'])
            ->name('registrations.approve');

        Route::post('/pendaftaran-toko/{id}/tolak', [StoreRegistrationController::class, 'reject'])
            ->name('registrations.reject');

        // Akun Pemilik Toko
        Route::get('/akun-pemilik-toko', [OwnerAccountController::class, 'index'])
            ->name('owners.index');

        Route::get('/akun-pemilik-toko/{id}', [OwnerAccountController::class, 'show'])
            ->name('owners.show');

        Route::post('/akun-pemilik-toko/{id}/status', [OwnerAccountController::class, 'toggleStatus'])
            ->name('owners.toggleStatus');

        // Kelola Data Toko
        Route::get('/data-toko', [StoreController::class, 'index'])
            ->name('stores.index');

        // Daftar Toko yang Diarsipkan
        // Harus diletakkan sebelum route /data-toko/{id}
        Route::get('/data-toko/arsip', [StoreController::class, 'archived'])
            ->name('stores.archived');

        // Pulihkan Toko
        Route::post('/data-toko/{id}/pulihkan', [StoreController::class, 'restore'])
            ->name('stores.restore');

        // Detail Toko
        Route::get('/data-toko/{id}', [StoreController::class, 'show'])
            ->name('stores.show');

        // Edit Toko
        Route::put('/data-toko/{id}', [StoreController::class, 'update'])
            ->name('stores.update');

        // Arsipkan Toko
        Route::delete('/data-toko/{id}', [StoreController::class, 'destroy'])
            ->name('stores.destroy');

        // Profil Admin
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profil/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profile.update');

    });