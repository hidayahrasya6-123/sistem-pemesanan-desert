
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemilikToko\StoreRegistrationController;
use App\Http\Controllers\PemilikToko\ProductController;
use App\Http\Controllers\PemilikToko\CategoryController;
use App\Http\Controllers\PemilikToko\LoginController;
use App\Http\Controllers\PemilikToko\DashboardController;
use App\Http\Controllers\PemilikToko\StoreController;
use App\Http\Controllers\PemilikToko\OrderController;
use App\Http\Controllers\PemilikToko\ProfileController;

// HALAMAN BERANDA
Route::get('/', function () {
    return view('welcome');
});

// REGISTRASI PEMILIK TOKO
Route::get('/registrasi-toko', [StoreRegistrationController::class, 'create'])
    ->name('pemilik.registrasi');

Route::post('/registrasi-toko', [StoreRegistrationController::class, 'store'])
    ->name('pemilik.registrasi.store');

// LOGIN PEMILIK TOKO
Route::get('/login-pemilik', [LoginController::class, 'create'])
    ->name('pemilik.login');

Route::post('/login-pemilik', [LoginController::class, 'store'])
    ->name('pemilik.login.store');

Route::post('/logout-pemilik', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('pemilik.logout');

// DASHBOARD DAN KELOLA TOKO PEMILIK
Route::middleware(['auth'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // INFORMASI TOKO
        Route::get('/toko', [StoreController::class, 'index'])
            ->name('toko.index');

        Route::get('/toko/edit', [StoreController::class, 'edit'])
            ->name('toko.edit');

        Route::put('/toko', [StoreController::class, 'update'])
            ->name('toko.update');

        // KELOLA PRODUK
        Route::resource('produk', ProductController::class)
            ->except(['show'])
            ->parameters(['produk' => 'product']);

        // KELOLA KATEGORI
        Route::resource('kategori', CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['kategori' => 'category']);

        // PESANAN MASUK
        Route::get('/pesanan', [OrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{id}', [OrderController::class, 'show'])
            ->name('pesanan.show');

        Route::put('/pesanan/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        // PROFIL PEMILIK TOKO
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profil.index');

        Route::get('/profil/edit', [ProfileController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

    });
