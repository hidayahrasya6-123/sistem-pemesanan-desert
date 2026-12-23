<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use App\Http\Middleware\PelangganMiddleware;

// ==========================================
// CONTROLLER PELANGGAN
// ==========================================
use App\Http\Controllers\Pelanggan\RegistrationController as PelangganRegistrationController;
use App\Http\Controllers\Pelanggan\RiwayatPesananController;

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
use App\Http\Controllers\PemilikToko\SalesReportController;
use App\Http\Controllers\PemilikToko\SalesReportPdfController;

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
// REGISTRASI PELANGGAN
// ==========================================
Route::get('/registrasi-pelanggan', [PelangganRegistrationController::class, 'create'])
    ->name('pelanggan.registrasi');

Route::post('/registrasi-pelanggan', [PelangganRegistrationController::class, 'store'])
    ->name('pelanggan.registrasi.store');

// ==========================================
// HALAMAN PUBLIK DESSERTBLOOM
// ==========================================

// BERANDA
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
// PEMESANAN PELANGGAN
// WAJIB LOGIN DAN ROLE PELANGGAN
// ==========================================
Route::middleware([PelangganMiddleware::class])
    ->group(function () {

        // FORMULIR PEMESANAN
        Route::get('/formulir-pemesanan/{product}', [PelangganController::class, 'formulirPemesanan'])
            ->name('pelanggan.formulir-pemesanan');

        // PROSES MEMBUAT PESANAN
        Route::post('/buat-pesanan', [PemesananController::class, 'store'])
            ->name('pelanggan.pesanan.store');

        // RIWAYAT PESANAN PELANGGAN
        Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index'])
            ->name('pelanggan.riwayat-pesanan');

    });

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
// ROUTE LOGIN DAN LOGOUT
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ==========================================
// HALAMAN ADMIN UTAMA
// ==========================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // PENDAFTARAN TOKO
        Route::get('/pendaftaran-toko', [AdminStoreRegistrationController::class, 'index'])
            ->name('registrations.index');

        Route::get('/pendaftaran-toko/{id}', [AdminStoreRegistrationController::class, 'show'])
            ->name('registrations.show');

        Route::post('/pendaftaran-toko/{id}/setujui', [AdminStoreRegistrationController::class, 'approve'])
            ->name('registrations.approve');

        Route::post('/pendaftaran-toko/{id}/tolak', [AdminStoreRegistrationController::class, 'reject'])
            ->name('registrations.reject');

        // AKUN PEMILIK TOKO
        Route::get('/akun-pemilik-toko', [OwnerAccountController::class, 'index'])
            ->name('owners.index');

        Route::get('/akun-pemilik-toko/{id}', [OwnerAccountController::class, 'show'])
            ->name('owners.show');

        Route::post('/akun-pemilik-toko/{id}/status', [OwnerAccountController::class, 'toggleStatus'])
            ->name('owners.toggleStatus');

        // DATA TOKO
        Route::get('/data-toko', [AdminStoreController::class, 'index'])
            ->name('stores.index');

        // DAFTAR TOKO YANG DIARSIPKAN
        Route::get('/data-toko/arsip', [AdminStoreController::class, 'archived'])
            ->name('stores.archived');

        // PULIHKAN TOKO
        Route::post('/data-toko/{id}/pulihkan', [AdminStoreController::class, 'restore'])
            ->name('stores.restore');

        // DETAIL TOKO
        Route::get('/data-toko/{id}', [AdminStoreController::class, 'show'])
            ->name('stores.show');

        // EDIT TOKO
        Route::get('/data-toko/{id}/edit', [AdminStoreController::class, 'edit'])
            ->name('stores.edit');

        Route::put('/data-toko/{id}', [AdminStoreController::class, 'update'])
            ->name('stores.update');

        // ARSIPKAN TOKO
        Route::delete('/data-toko/{id}', [AdminStoreController::class, 'destroy'])
            ->name('stores.destroy');

        // PROFIL ADMIN
        Route::get('/profil', [AdminProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profil/edit', [AdminProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profil', [AdminProfileController::class, 'update'])
            ->name('profile.update');

    });

// ==========================================
// HALAMAN PEMILIK TOKO
// ==========================================
Route::middleware(['auth'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {

        // DASHBOARD PEMILIK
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

        // LAPORAN PENJUALAN
        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])
            ->name('laporan.index');

        // DOWNLOAD LAPORAN PENJUALAN PDF
        Route::get('/laporan-penjualan/download', [SalesReportPdfController::class, 'download'])
            ->name('laporan.download');

        // PROFIL PEMILIK
        Route::get('/profil', [PemilikProfileController::class, 'index'])
            ->name('profil.index');

        Route::get('/profil/edit', [PemilikProfileController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [PemilikProfileController::class, 'update'])
            ->name('profil.update');

    });