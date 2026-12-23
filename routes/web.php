<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;

// CONTROLLER PEMILIK TOKO
use App\Http\Controllers\PemilikToko\StoreRegistrationController as PemilikStoreRegistrationController;
use App\Http\Controllers\PemilikToko\ProductController;
use App\Http\Controllers\PemilikToko\CategoryController;
use App\Http\Controllers\PemilikToko\LoginController;
use App\Http\Controllers\PemilikToko\DashboardController as PemilikDashboardController;
use App\Http\Controllers\PemilikToko\StoreController as PemilikStoreController;
use App\Http\Controllers\PemilikToko\OrderController as PemilikOrderController;
use App\Http\Controllers\PemilikToko\ProfileController as PemilikProfileController;
use App\Http\Controllers\PemilikToko\SalesReportController;
use App\Http\Controllers\PemilikToko\SalesReportPdfController;

// CONTROLLER ADMIN
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StoreRegistrationController as AdminStoreRegistrationController;
use App\Http\Controllers\Admin\OwnerAccountController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StoreManagementController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RankingController;


// ==========================================
// ROUTE PELANGGAN
// ==========================================

Route::get('/', [PelangganController::class, 'beranda'])->name('pelanggan.beranda');
Route::get('/beranda', [PelangganController::class, 'beranda'])->name('pelanggan.beranda-alt');
Route::get('/tentang', [PelangganController::class, 'tentang'])->name('pelanggan.tentang');
Route::get('/daftar-toko', [PelangganController::class, 'daftarToko'])->name('pelanggan.daftar-toko');
Route::get('/detail-toko/{store}', [PelangganController::class, 'detailToko'])->name('pelanggan.detail-toko');
Route::get('/daftar-produk/{store}', [PelangganController::class, 'daftarProduk'])->name('pelanggan.daftar-produk');
Route::get('/detail-produk/{product}', [PelangganController::class, 'detailProduk'])->name('pelanggan.detail-produk');
Route::get('/formulir-pemesanan/{product}', [PelangganController::class, 'formulirPemesanan'])->name('pelanggan.formulir-pemesanan');
Route::post('/buat-pesanan', [PemesananController::class, 'store'])->name('pelanggan.pesanan.store');
Route::get('/konfirmasi-pesanan', [PelangganController::class, 'konfirmasiPesanan'])->name('pelanggan.konfirmasi-pesanan');
Route::get('/cek-status', [PelangganController::class, 'cekStatus'])->name('pelanggan.cek-status');
Route::get('/galeri', [PelangganController::class, 'galeri'])->name('pelanggan.galeri');
Route::get('/kontak', [PelangganController::class, 'kontak'])->name('pelanggan.kontak');


// ==========================================
// REGISTRASI DAN LOGIN PEMILIK TOKO
// ==========================================

Route::get('/registrasi-toko', [PemilikStoreRegistrationController::class, 'create'])->name('pemilik.registrasi');
Route::post('/registrasi-toko', [PemilikStoreRegistrationController::class, 'store'])->name('pemilik.registrasi.store');

Route::get('/login-pemilik', [LoginController::class, 'create'])->name('pemilik.login');
Route::post('/login-pemilik', [LoginController::class, 'store'])->name('pemilik.login.store');

Route::post('/logout-pemilik', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('pemilik.logout');


// ==========================================
// LOGIN DAN LOGOUT ADMIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// HALAMAN ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // ==========================================
        // MANAJEMEN TOKO
        // ==========================================

        Route::get('/manajemen-toko', [StoreManagementController::class, 'index'])
            ->name('manajemen-toko.index');

        Route::get('/manajemen-toko/{id}/edit', [AdminStoreController::class, 'edit'])
            ->whereNumber('id')
            ->name('manajemen-toko.edit');

        Route::get('/manajemen-toko/{id}', [AdminStoreController::class, 'show'])
            ->whereNumber('id')
            ->name('manajemen-toko.show');

        Route::put('/manajemen-toko/{id}', [AdminStoreController::class, 'update'])
            ->whereNumber('id')
            ->name('manajemen-toko.update');

        Route::post('/manajemen-toko/{id}/arsipkan', [AdminStoreController::class, 'destroy'])
            ->whereNumber('id')
            ->name('manajemen-toko.archive');

        Route::post('/manajemen-toko/{id}/pulihkan', [AdminStoreController::class, 'restore'])
            ->whereNumber('id')
            ->name('manajemen-toko.restore');


        // ==========================================
        // PENGALIHAN ALAMAT DATA TOKO LAMA
        // ==========================================

        Route::redirect('/data-toko', '/admin/manajemen-toko')
            ->name('stores.index');

        Route::get('/data-toko/arsip', function () {
            return redirect()->route('admin.manajemen-toko.index', ['tab' => 'archived']);
        })->name('stores.archived');

        Route::get('/data-toko/{id}/edit', function ($id) {
            return redirect()->route('admin.manajemen-toko.edit', $id);
        })->whereNumber('id')->name('stores.edit');

        Route::get('/data-toko/{id}', function ($id) {
            return redirect()->route('admin.manajemen-toko.show', $id);
        })->whereNumber('id')->name('stores.show');


        // ==========================================
        // PENDAFTARAN TOKO
        // ==========================================

        Route::get('/pendaftaran-toko', [AdminStoreRegistrationController::class, 'index'])
            ->name('registrations.index');

        Route::get('/pendaftaran-toko/{id}', [AdminStoreRegistrationController::class, 'show'])
            ->name('registrations.show');

        Route::post('/pendaftaran-toko/{id}/setujui', [AdminStoreRegistrationController::class, 'approve'])
            ->name('registrations.approve');

        Route::post('/pendaftaran-toko/{id}/tolak', [AdminStoreRegistrationController::class, 'reject'])
            ->name('registrations.reject');


        // ==========================================
        // AKUN PEMILIK TOKO
        // ==========================================

        Route::get('/akun-pemilik-toko', [OwnerAccountController::class, 'index'])
            ->name('owners.index');

        Route::get('/akun-pemilik-toko/{id}', [OwnerAccountController::class, 'show'])
            ->name('owners.show');

        Route::post('/akun-pemilik-toko/{id}/status', [OwnerAccountController::class, 'toggleStatus'])
            ->name('owners.toggleStatus');


        // ==========================================
        // PESANAN ADMIN
        // ==========================================

        Route::get('/pesanan', [AdminOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])
            ->whereNumber('order')
            ->name('pesanan.show');


        // ==========================================
        // RANKING ADMIN - BARU
        // ==========================================

        Route::get('/ranking', [RankingController::class, 'index'])
            ->name('ranking.index');


        // ==========================================
        // PROFIL ADMIN
        // ==========================================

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

        // DASHBOARD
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


        // PESANAN PEMILIK TOKO
        Route::get('/pesanan', [PemilikOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{id}', [PemilikOrderController::class, 'show'])
            ->name('pesanan.show');

        Route::put('/pesanan/{id}/status', [PemilikOrderController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');


        // LAPORAN PENJUALAN
        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])
            ->name('laporan.index');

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