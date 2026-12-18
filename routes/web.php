
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;

// ==========================================
// CONTROLLER PEMILIK TOKO
// ==========================================
use App\Http\Controllers\PemilikToko\StoreRegistrationController as PemilikStoreRegistrationController;
use App\Http\Controllers\PemilikToko\ProductController;
use App\Http\Controllers\PemilikToko\CategoryController;
use App\Http\Controllers\PemilikToko\LoginController;
use App\Http\Controllers\PemilikToko\DashboardController as PemilikDashboardController;
use App\Http\Controllers\PemilikToko\StoreController as PemilikStoreController;
use App\Http\Controllers\PemilikToko\OrderController;
use App\Http\Controllers\PemilikToko\ProfileController as PemilikProfileController;

// ==========================================
// CONTROLLER ADMIN
// ==========================================
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StoreRegistrationController as AdminStoreRegistrationController;
use App\Http\Controllers\Admin\OwnerAccountController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

// ==========================================
// ROUTE BERANDA PELANGGAN
// ==========================================
Route::get('/', [PelangganController::class, 'beranda'])
    ->name('pelanggan.beranda');

Route::get('/beranda', [PelangganController::class, 'beranda'])
    ->name('pelanggan.beranda-alt');

// TENTANG KAMI
Route::get('/tentang', [PelangganController::class, 'tentang'])
    ->name('pelanggan.tentang');

// DAFTAR TOKO
Route::get('/daftar-toko', [PelangganController::class, 'daftarToko'])
    ->name('pelanggan.daftar-toko');

// DETAIL TOKO
Route::get('/detail-toko/{store}', [PelangganController::class, 'detailToko'])
    ->name('pelanggan.detail-toko');

// DAFTAR PRODUK
Route::get('/daftar-produk/{store}', [PelangganController::class, 'daftarProduk'])
    ->name('pelanggan.daftar-produk');

// DETAIL PRODUK
Route::get('/detail-produk/{product}', [PelangganController::class, 'detailProduk'])
    ->name('pelanggan.detail-produk');
// FORMULIR PEMESANAN
Route::get('/formulir-pemesanan/{product}', [PelangganController::class, 'formulirPemesanan'])
    ->name('pelanggan.formulir-pemesanan');

// KONFIRMASI PESANAN
Route::get('/konfirmasi-pesanan', [PelangganController::class, 'konfirmasiPesanan'])
    ->name('pelanggan.konfirmasi-pesanan');

// CEK STATUS
Route::get('/cek-status', [PelangganController::class, 'cekStatus'])
    ->name('pelanggan.cek-status');

// GALERI
Route::get('/galeri', [PelangganController::class, 'galeri'])
    ->name('pelanggan.galeri');

// KONTAK
Route::get('/kontak', [PelangganController::class, 'kontak'])
    ->name('pelanggan.kontak');

// ==========================================
// REGISTRASI DAN LOGIN PEMILIK TOKO
// ==========================================
Route::get('/registrasi-toko', [PemilikStoreRegistrationController::class, 'create'])
    ->name('pemilik.registrasi');

Route::post('/registrasi-toko', [PemilikStoreRegistrationController::class, 'store'])
    ->name('pemilik.registrasi.store');

Route::get('/login-pemilik', [LoginController::class, 'create'])
    ->name('pemilik.login');

Route::post('/login-pemilik', [LoginController::class, 'store'])
    ->name('pemilik.login.store');

Route::post('/logout-pemilik', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('pemilik.logout');

// ==========================================
// ROUTE LOGIN DAN LOGOUT ADMIN
// ==========================================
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
    
    Route::middleware(['auth'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

        Route::get('/dashboard', [PemilikDashboardController::class, 'index'])
            ->name('dashboard');

        // INFORMASI TOKO
        Route::get('/toko', [PemilikStoreController::class, 'index'])
            ->name('toko.index');

        Route::get('/toko/edit', [PemilikStoreController::class, 'edit'])
            ->name('toko.edit');

        Route::put('/toko', [PemilikStoreController::class, 'update'])
            ->name('toko.update');

        // PRODUK
        Route::resource('produk', ProductController::class)
            ->except(['show'])
            ->parameters(['produk' => 'product']);

        // KATEGORI
        Route::resource('kategori', CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['kategori' => 'category']);

        // PESANAN
        Route::get('/pesanan', [OrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{id}', [OrderController::class, 'show'])
            ->name('pesanan.show');

        Route::put('/pesanan/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        // PROFIL PEMILIK
        Route::get('/profil', [PemilikProfileController::class, 'index'])
            ->name('profil.index');

        Route::get('/profil/edit', [PemilikProfileController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [PemilikProfileController::class, 'update'])
            ->name('profil.update');
    });
