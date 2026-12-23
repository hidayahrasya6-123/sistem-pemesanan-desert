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
            ->join('users as u', 'u.id', '=', 'stores.user_id')
            ->select(
                'stores.id',
                'stores.store_name as name',
                'stores.description',
                DB::raw('COALESCE(stores.banner, stores.logo) as image')
            )
            ->selectRaw('(
                SELECT COUNT(*)
                FROM products
                WHERE products.store_id = stores.id
                AND products.is_available = 1
            ) as products_count')
            ->where('stores.status', 'approved')
            ->whereNull('stores.deleted_at')
            ->where('u.is_active', true)
            ->orderByDesc('stores.id')
            ->get();

        return view('pelanggan.daftar-toko', compact('stores'));
    }

    // DETAIL TOKO
    public function detailToko($store)
    {
        $store = DB::table('stores')
            ->join('users as u', 'u.id', '=', 'stores.user_id')
            ->select(
                'stores.id',
                'stores.store_name as name',
                'stores.description',
                'stores.phone',
                'stores.address',
                DB::raw('COALESCE(stores.banner, stores.logo) as image')
            )
            ->where('stores.id', $store)
            ->where('stores.status', 'approved')
            ->whereNull('stores.deleted_at')
            ->where('u.is_active', true)
            ->first();

        abort_if(
            !$store,
            404,
            'Toko tidak tersedia atau sedang dinonaktifkan.'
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

        return view('pelanggan.detail-toko', compact('store'));
    }

    // DAFTAR PRODUK BERDASARKAN TOKO
    public function daftarProduk($store = null)
    {
        if (!$store) {
            return redirect()->route('pelanggan.daftar-toko');
        }

        $store = DB::table('stores')
            ->join('users as u', 'u.id', '=', 'stores.user_id')
            ->select(
                'stores.id',
                'stores.store_name as name',
                'stores.description',
                'stores.phone',
                'stores.address',
                DB::raw('COALESCE(stores.banner, stores.logo) as image')
            )
            ->where('stores.id', $store)
            ->where('stores.status', 'approved')
            ->whereNull('stores.deleted_at')
            ->where('u.is_active', true)
            ->first();

        abort_if(
            !$store,
            404,
            'Toko tidak tersedia atau sedang dinonaktifkan.'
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

    // DETAIL PRODUK BERDASARKAN ID
    public function detailProduk($product)
    {
        $product = DB::table('products as p')
            ->join('stores as s', 's.id', '=', 'p.store_id')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->where('p.id', $product)
            ->where('p.is_available', true)
            ->where('s.status', 'approved')
            ->whereNull('s.deleted_at')
            ->where('u.is_active', true)
            ->select(
                'p.id',
                'p.store_id',
                'p.product_name as name',
                'p.description',
                'p.price',
                'p.image',
                'p.stock',
                's.store_name as store_name'
            )
            ->first();

        abort_if(
            !$product,
            404,
            'Produk tidak tersedia atau toko sedang dinonaktifkan.'
        );

        return view('pelanggan.detail-produk', compact('product'));
    }

    // FORMULIR PEMESANAN BERDASARKAN PRODUK
    public function formulirPemesanan($product)
    {
        $product = DB::table('products as p')
            ->join('stores as s', 's.id', '=', 'p.store_id')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->where('p.id', $product)
            ->where('p.is_available', true)
            ->where('s.status', 'approved')
            ->whereNull('s.deleted_at')
            ->where('u.is_active', true)
            ->select(
                'p.id',
                'p.store_id',
                'p.product_name as name',
                'p.description',
                'p.price',
                'p.image',
                'p.stock',
                's.store_name as store_name',
                's.shipping_fee',
                's.bank_name',
                's.bank_account_name',
                's.bank_account_number',
                's.qris_image'
            )
            ->first();

        abort_if(
            !$product,
            404,
            'Produk tidak tersedia atau toko sedang dinonaktifkan.'
        );

        abort_if(
            $product->stock < 1,
            404,
            'Stok produk sedang habis.'
        );

        // Ongkir mengikuti tarif toko pemilik produk.
        $shippingFee = (float) ($product->shipping_fee ?? 0);

        return view(
            'pelanggan.formulir-pemesanan',
            compact('product', 'shippingFee')
        );
    }

    // KONFIRMASI PESANAN
    public function konfirmasiPesanan()
    {
        return view('pelanggan.konfirmasi-pesanan');
    }

    // CEK STATUS PESANAN
    public function cekStatus(Request $request)
    {
        $kode = $request->query('kode');

        $pesanan = null;
        $detailPesanan = collect();

        if ($kode) {
            $pesanan = DB::table('orders as o')
                ->join('stores as s', 's.id', '=', 'o.store_id')
                ->where('o.order_code', $kode)
                ->select('o.*', 's.store_name')
                ->first();

            if ($pesanan) {
                $detailPesanan = DB::table('order_details')
                    ->where('order_id', $pesanan->id)
                    ->get();
            }
        }

        return view('pelanggan.cek-status', compact(
            'kode',
            'pesanan',
            'detailPesanan'
        ));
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