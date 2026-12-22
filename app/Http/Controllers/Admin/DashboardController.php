<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung seluruh toko
        $totalStores = DB::table('stores')->count();

        // Menghitung pendaftaran toko yang menunggu persetujuan
        $pendingRegistrations = DB::table('store_registrations')
            ->where('status', 'pending')
            ->count();

        // Mengambil 5 pendaftaran terbaru yang masih menunggu
        $notifications = DB::table('store_registrations')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStores',
            'pendingRegistrations',
            'notifications'
        ));
    }
}