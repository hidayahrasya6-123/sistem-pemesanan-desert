<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('store');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('store', function ($storeQuery) use ($search) {
                        $storeQuery->where('store_name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'menunggu')->count();

        $completedOrders = Order::where('status', 'selesai')->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'completedOrders'
        ));
    }

    public function show($id)
    {
        $order = Order::with(['store', 'orderDetails.product'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }
}
