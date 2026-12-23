<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreRegistration;
use Illuminate\Http\Request;

class StoreManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $tab = $request->input('tab', 'pending');

        if (!in_array($tab, ['pending', 'stores', 'rejected', 'archived'], true)) {
            $tab = 'pending';
        }

        $pendingCount = StoreRegistration::where('status', 'pending')->count();
        $rejectedCount = StoreRegistration::where('status', 'rejected')->count();
        $storeCount = Store::count();
        $archivedCount = Store::onlyTrashed()->count();

        $registrations = null;
        $stores = null;

        if (in_array($tab, ['pending', 'rejected'], true)) {
            $query = StoreRegistration::with('user')
                ->where('status', $tab);

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('store_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('email', 'like', "%{$search}%");
                        });
                });
            }

            $registrations = $query->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            $query = $tab === 'archived'
                ? Store::onlyTrashed()
                : Store::query();

            $query->with('user');

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('store_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('email', 'like', "%{$search}%");
                        });
                });
            }

            $stores = $query->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.manajemen-toko.index', compact(
            'search',
            'tab',
            'pendingCount',
            'rejectedCount',
            'storeCount',
            'archivedCount',
            'registrations',
            'stores'
        ));
    }
}