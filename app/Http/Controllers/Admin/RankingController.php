<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'toko');
        $search = trim($request->query('search', ''));

        if (!in_array($tab, ['toko', 'pelanggan', 'produk'], true)) {
            $tab = 'toko';
        }

        $rankingToko = collect();
        $rankingPelanggan = collect();
        $rankingProduk = collect();

        // =========================
        // RANKING TOKO
        // =========================
        if ($tab === 'toko') {
            $rankingToko = DB::table('stores as s')
                ->leftJoin('orders as o', function ($join) {
                    $join->on('s.id', '=', 'o.store_id')
                        ->where('o.status', '=', 'selesai');
                })
                ->where('s.status', 'approved')
                ->whereNull('s.deleted_at')
                ->select(
                    's.id',
                    's.store_name'
                )
                ->selectRaw('COUNT(o.id) as jumlah_pesanan')
                ->selectRaw('COALESCE(SUM(o.total_price), 0) as total_penjualan')
                ->groupBy('s.id', 's.store_name')
                ->orderByDesc('total_penjualan')
                ->orderBy('s.store_name')
                ->orderBy('s.id')
                ->get();
        }

        // =========================
        // RANKING PELANGGAN
        // =========================
        if ($tab === 'pelanggan') {
            $rankingPelanggan = DB::table('orders as o')
                ->where('o.status', 'selesai')
                ->select(
                    'o.customer_name',
                    'o.customer_phone'
                )
                ->selectRaw('COUNT(o.id) as jumlah_pesanan')
                ->selectRaw('COALESCE(SUM(o.total_price), 0) as total_belanja')
                ->groupBy(
                    'o.customer_name',
                    'o.customer_phone'
                )
                ->orderByDesc('jumlah_pesanan')
                ->orderByDesc('total_belanja')
                ->orderBy('o.customer_name')
                ->orderBy('o.customer_phone')
                ->get();
        }

        // =========================
        // RANKING PRODUK
        // =========================
        if ($tab === 'produk') {
            $rankingProduk = DB::table('order_details as od')
                ->join('orders as o', 'o.id', '=', 'od.order_id')
                ->join('stores as s', 's.id', '=', 'o.store_id')
                ->where('o.status', 'selesai')
                ->select(
                    'od.product_name',
                    's.id as store_id',
                    's.store_name'
                )
                ->selectRaw('SUM(od.quantity) as jumlah_terjual')
                ->selectRaw('COALESCE(SUM(od.subtotal), 0) as total_penjualan')
                ->groupBy(
                    'od.product_name',
                    's.id',
                    's.store_name'
                )
                ->orderByDesc('jumlah_terjual')
                ->orderByDesc('total_penjualan')
                ->orderBy('od.product_name')
                ->orderBy('s.id')
                ->get();
        }

        // =========================
        // DATA SESUAI TAB AKTIF
        // =========================
        $dataRanking = match ($tab) {
            'toko' => $rankingToko,
            'pelanggan' => $rankingPelanggan,
            'produk' => $rankingProduk,
        };

        // =========================
        // NOMOR PERINGKAT ASLI
        // =========================
        $dataRanking = $dataRanking->values()->map(function ($item, $index) {
            $item->peringkat = $index + 1;
            return $item;
        });

        // =========================
        // SISTEM PENCARIAN
        // =========================
        if ($search !== '') {
            $keyword = mb_strtolower($search);

            $dataRanking = $dataRanking->filter(function ($item) use ($tab, $keyword) {

                $fields = match ($tab) {
                    'toko' => [
                        $item->store_name
                    ],

                    'pelanggan' => [
                        $item->customer_name,
                        $item->customer_phone
                    ],

                    'produk' => [
                        $item->product_name,
                        $item->store_name
                    ],
                };

                foreach ($fields as $field) {
                    if (str_contains(
                        mb_strtolower((string) $field),
                        $keyword
                    )) {
                        return true;
                    }
                }

                return false;
            });
        }

        // =========================
        // PERINGKAT TERTINGGI
        // DAN TERENDAH
        // =========================
        $rankingTertinggi = $dataRanking->first();
        $rankingTerendah = $dataRanking->last();

        // =========================
        // MASUKKAN KE TAB AKTIF
        // =========================
        if ($tab === 'toko') {
            $rankingToko = $dataRanking;
        }

        if ($tab === 'pelanggan') {
            $rankingPelanggan = $dataRanking;
        }

        if ($tab === 'produk') {
            $rankingProduk = $dataRanking;
        }

        // =========================
        // KIRIM DATA KE BLADE
        // =========================
        return view('admin.ranking.index', compact(
            'tab',
            'search',
            'rankingToko',
            'rankingPelanggan',
            'rankingProduk',
            'rankingTertinggi',
            'rankingTerendah'
        ));
    }
}