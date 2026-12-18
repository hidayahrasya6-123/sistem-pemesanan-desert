<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $store = Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();

        $totalProducts = Product::where('store_id', $store->id)->count();

        $totalCategories = Category::where('store_id', $store->id)->count();

        $totalOrders = Order::where('store_id', $store->id)->count();

        $pendingOrders = Order::where('store_id', $store->id)
            ->where('status', 'menunggu')
            ->count();

        $latestOrders = Order::where('store_id', $store->id)
            ->latest()
            ->take(5)
            ->get();

        return view('pemilik.dashboard', compact(
            'store',
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'latestOrders'
        ));
    }
}
