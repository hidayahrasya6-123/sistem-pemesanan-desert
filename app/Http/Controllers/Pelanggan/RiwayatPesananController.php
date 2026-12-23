<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiwayatPesananController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['store', 'orderDetails'])
            ->latest()
            ->paginate(10);

        return view('pelanggan.riwayat-pesanan', compact('orders'));
    }
}