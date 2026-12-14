<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private function getStore()
    {
        return Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();
    }

    // Menampilkan daftar pesanan
    public function index()
    {
        $store = $this->getStore();

        $orders = Order::where('store_id', $store->id)
            ->latest()
            ->paginate(10);

        return view('pemilik.pesanan.index', compact(
            'store',
            'orders'
        ));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $store = $this->getStore();

        $order = Order::with('orderDetails.product')
            ->where('store_id', $store->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('pemilik.pesanan.show', compact(
            'store',
            'order'
        ));
    }

    // Memperbarui status pesanan
    public function updateStatus(Request $request, $id)
    {
        $store = $this->getStore();

        $order = Order::where('store_id', $store->id)
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,siap_diambil,dikirim,selesai,dibatalkan',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('pemilik.pesanan.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
}