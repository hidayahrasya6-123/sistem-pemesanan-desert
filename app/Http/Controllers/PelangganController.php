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

    // DAFTAR TOKO
    public function daftarToko()
    {
        $stores = DB::table('stores')
            ->select(
                'id',
                'store_name as name',
                'description',
                DB::raw('COALESCE(banner, logo) as image')
            )
            ->selectRaw('(
                SELECT COUNT(*)
                FROM products
                WHERE products.store_id = stores.id
                AND products.is_available = 1
            ) as products_count')
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->get();

        return view('pelanggan.daftar-toko', compact('stores'));
    }

    // DETAIL TOKO
    public function detailToko($store)
    {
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
            ->orderByDesc('id')
            ->get();

        return view('pelanggan.detail-toko', compact('store'));
    }

    // DAFTAR PRODUK BERDASARKAN TOKO
    public function daftarProduk($store = null)
    {
        if (!$store) {
            return redirect()->route('pelanggan.daftar-toko');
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

        abort_if(
            !$store,
            404,
            'Toko tidak ditemukan atau belum disetujui.'
        );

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
            ->orderByDesc('id')
            ->get();

        return view('pelanggan.daftar-produk', compact('store'));
    }

    // DETAIL PRODUK
    public function detailProduk()
    {
        return view('pelanggan.detail-produk');
    }

    // FORMULIR PEMESANAN
    public function formulirPemesanan()
    {
        return view('pelanggan.formulir-pemesanan');
    }

    // KONFIRMASI PESANAN
    public function konfirmasiPesanan()
    {
        return view('pelanggan.konfirmasi-pesanan');
    }

    // CEK STATUS
    public function cekStatus()
    {
        return view('pelanggan.cek-status');
    }

    // GALERI
    public function galeri()
    {
        return view('pelanggan.galeri');
    }

    // KONTAK
    public function kontak()
    {
        return view('pelanggan.kontak');
    }
}