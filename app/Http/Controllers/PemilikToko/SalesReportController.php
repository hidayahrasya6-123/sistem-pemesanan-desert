<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesReportController extends Controller
{
    private function getStore()
    {
        return Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();
    }

    public function index(Request $request)
    {
        $store = $this->getStore();

        // Filter tanggal
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        // Query pesanan selesai milik toko yang sedang login
        $query = Order::with('orderDetails')
            ->where('store_id', $store->id)
            ->where('status', 'selesai');

        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai) {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        // Salinan query untuk statistik
        $statistikQuery = clone $query;

        // Total omzet
        $totalOmzet = (clone $statistikQuery)->sum('total_price');

        // Jumlah transaksi selesai
        $jumlahTransaksi = (clone $statistikQuery)->count();

        // Jumlah produk terjual
        $jumlahProdukTerjual = (clone $statistikQuery)
            ->with('orderDetails')
            ->get()
            ->sum(function ($order) {
                return $order->orderDetails->sum('quantity');
            });

        // Rincian pesanan
        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.laporan.index', compact(
            'store',
            'tanggalMulai',
            'tanggalSelesai',
            'totalOmzet',
            'jumlahTransaksi',
            'jumlahProdukTerjual',
            'orders'
        ));
    }
}
