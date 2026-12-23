<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $storeId = $request->input('store_id');
        $status = $request->input('status');

        $query = Order::with(['store', 'orderDetails']);

        // Pencarian pesanan
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('store', function ($store) use ($search) {
                        $store->where('store_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan toko
        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        // Filter berdasarkan status pesanan
        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stores = Store::orderBy('store_name')->get();

        return view('admin.pesanan.index', compact(
            'orders',
            'stores',
            'search',
            'storeId',
            'status'
        ));
    }

    public function show(Order $order)
    {
        $order->load(['store', 'orderDetails']);

        return view('admin.pesanan.show', compact('order'));
    }
}