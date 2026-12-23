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

        // Menghitung seluruh akun pemilik toko
        $totalOwners = DB::table('users')
            ->where('role', 'pemilik_toko')
            ->count();

        // Mengambil 5 pendaftaran terbaru yang masih menunggu
        $notifications = DB::table('store_registrations')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Mengirim seluruh data ke halaman dashboard
        return view('admin.dashboard', compact(
            'totalStores',
            'pendingRegistrations',
            'totalOwners',
            'notifications'
        ));
    }
}