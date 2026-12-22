<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerAccountController extends Controller
{
    /**
     * Menampilkan akun aktif dan nonaktif secara terpisah.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $baseQuery = User::where('role', 'pemilik_toko');

        // Pencarian nama pemilik, email, dan nama toko.
        if ($search !== '') {
            $keyword = '%' . mb_strtolower($search) . '%';

            $baseQuery->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$keyword])
                    ->orWhereExists(function ($subQuery) use ($keyword) {
                        $subQuery->select(DB::raw(1))
                            ->from('stores')
                            ->whereColumn('stores.user_id', 'users.id')
                            ->whereRaw('LOWER(stores.store_name) LIKE ?', [$keyword]);
                    });
            });
        }

        // Daftar akun aktif.
        $activeOwners = (clone $baseQuery)
            ->where('is_active', 1)
            ->latest()
            ->paginate(10, ['*'], 'active_page')
            ->withQueryString();

        // Daftar akun nonaktif.
        $inactiveOwners = (clone $baseQuery)
            ->where(function ($q) {
                $q->where('is_active', 0)
                    ->orWhereNull('is_active');
            })
            ->latest()
            ->paginate(10, ['*'], 'inactive_page')
            ->withQueryString();

        // Total akun berdasarkan status.
        $totalActive = (clone $baseQuery)
            ->where('is_active', 1)
            ->count();

        $totalInactive = (clone $baseQuery)
            ->where(function ($q) {
                $q->where('is_active', 0)
                    ->orWhereNull('is_active');
            })
            ->count();

        return view('admin.owners.index', compact(
            'activeOwners',
            'inactiveOwners',
            'totalActive',
            'totalInactive',
            'search'
        ));
    }

    /**
     * Menampilkan detail akun pemilik toko.
     */
    public function show($id)
    {
        $owner = User::with('stores')
            ->where('role', 'pemilik_toko')
            ->findOrFail($id);

        return view('admin.owners.show', compact('owner'));
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pemilik
     * sekaligus memulihkan atau mengarsipkan tokonya.
     */
    public function toggleStatus($id)
    {
        $owner = User::where('role', 'pemilik_toko')
            ->findOrFail($id);

        $newStatus = !$owner->is_active;

        DB::transaction(function () use ($owner, $newStatus) {

            // Ubah status akun pemilik.
            DB::table('users')
                ->where('id', $owner->id)
                ->update([
                    'is_active' => $newStatus ? 1 : 0,
                ]);

            // Cari toko pemilik, termasuk toko yang sudah diarsipkan.
            $store = Store::withTrashed()
                ->where('user_id', $owner->id)
                ->first();

            if ($store) {
                if ($newStatus) {
                    // Pulihkan toko jika sebelumnya diarsipkan.
                    if ($store->trashed()) {
                        $store->restore();
                    }
                } else {
                    // Arsipkan toko jika belum diarsipkan.
                    if (!$store->trashed()) {
                        $store->delete();
                    }
                }
            }
        });

        $message = $newStatus
            ? 'Akun pemilik berhasil diaktifkan dan toko otomatis dipulihkan.'
            : 'Akun pemilik berhasil dinonaktifkan dan toko otomatis diarsipkan.';

        return back()->with('success', $message);
    }
}
