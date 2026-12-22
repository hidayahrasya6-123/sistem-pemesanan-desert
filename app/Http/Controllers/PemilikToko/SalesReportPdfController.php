<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesReportPdfController extends Controller
{
    public function download(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $store = Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        $query = Order::with('orderDetails')
            ->where('store_id', $store->id)
            ->where('status', 'selesai');

        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai) {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $orders = $query->latest()->get();

        $totalOmzet = $orders->sum('total_price');
        $jumlahTransaksi = $orders->count();

        $jumlahProdukTerjual = $orders->sum(function ($order) {
            return $order->orderDetails->sum('quantity');
        });

        $pdf = Pdf::loadView('pemilik.laporan.pdf', compact(
            'store',
            'orders',
            'tanggalMulai',
            'tanggalSelesai',
            'totalOmzet',
            'jumlahTransaksi',
            'jumlahProdukTerjual'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-' . $store->slug . '.pdf');
    }
}
