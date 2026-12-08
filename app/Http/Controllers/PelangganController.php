<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function beranda()
    {
        return view('pelanggan.beranda');
    }

    public function tentang()
    {
        return view('pelanggan.tentang');
    }

    public function daftarToko()
    {
        return view('pelanggan.daftar-toko');
    }

    public function detailToko()
    {
        return view('pelanggan.detail-toko');
    }

    public function daftarProduk($store = null)
{
    if (!$store) {
    return redirect('/daftar-toko');
}

    $store = DB::table('stores')
        ->select(
            'id',
            'store_name as name',
            'description',
            'phone',
            'address',
            DB::raw('COALESCE(banner, logo) as image')
        )
        ->where('id', $store)
        ->where('status', 'approved')
        ->first();

    abort_if(!$store, 404, 'Toko tidak ditemukan atau belum disetujui.');

    $store->products = DB::table('products')
        ->where('store_id', $store->id)
        ->where('is_available', true)
        ->select(
            'id',
            'product_name as name',
            'description',
            'price',
            'image',
            'stock'
        )
        ->get();

    return view('pelanggan.daftar-produk', compact('store'));
}

    public function detailProduk()
    {
        return view('pelanggan.detail-produk');
    }

    public function formulirPemesanan()
    {
        return view('pelanggan.formulir-pemesanan');
    }

    public function konfirmasiPesanan()
    {
        return view('pelanggan.konfirmasi-pesanan');
    }

    public function cekStatus()
    {
        return view('pelanggan.cek-status');
    }

    public function galeri()
    {
        return view('pelanggan.galeri');
    }

    public function kontak()
    {
        return view('pelanggan.kontak');
    }
}