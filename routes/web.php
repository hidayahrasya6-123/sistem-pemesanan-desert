
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;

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
