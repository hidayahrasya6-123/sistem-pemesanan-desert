<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    /**
     * Menampilkan daftar toko aktif.
     */
    public function index(Request $request)
    {
        $totalStores = Store::count();

        $approvedStores = Store::where('status', 'approved')->count();

        $pendingStores = Store::where('status', 'pending')->count();

        $search = trim($request->input('search', ''));

        $query = Store::with('user');

        if ($search !== '') {
            $keyword = '%' . mb_strtolower($search) . '%';

            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(store_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(owner_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$keyword]);
            });
        }

        $stores = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.stores.index', compact(
            'stores',
            'totalStores',
            'approvedStores',
            'pendingStores',
            'search'
        ));
    }

    /**
     * Menampilkan detail toko.
     */
    public function show($id)
    {
        $store = Store::with('user')->findOrFail($id);

        return view('admin.stores.show', compact('store'));
    }

    /**
     * Memperbarui informasi toko.
     */
    public function update(Request $request, $id)
    {
        $store = Store::findOrFail($id);

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['store_name']);

        $store->update($validated);

        return redirect()
            ->route('admin.stores.show', $store->id)
            ->with('success', 'Informasi toko berhasil diperbarui.');
    }

    /**
     * Menampilkan daftar toko yang diarsipkan.
     */
    public function archived(Request $request)
    {
        $search = trim($request->input('search', ''));

        $query = Store::onlyTrashed()->with('user');

        if ($search !== '') {
            $keyword = '%' . mb_strtolower($search) . '%';

            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(store_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(owner_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$keyword]);
            });
        }

        $stores = $query->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.stores.archived', compact(
            'stores',
            'search'
        ));
    }

    /**
     * Mengarsipkan toko dan menonaktifkan akun pemilik.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $store = Store::with('user')->findOrFail($id);

            // Arsipkan toko.
            $store->delete();

            // Nonaktifkan akun pemilik.
            if ($store->user) {
                $store->user->update([
                    'is_active' => 0,
                ]);
            }
        });

        return redirect()
            ->route('admin.stores.index')
            ->with('success', 'Toko berhasil diarsipkan dan akun pemilik berhasil dinonaktifkan. Data produk dan riwayat pesanan tetap tersimpan.');
    }

    /**
     * Memulihkan toko dan mengaktifkan kembali akun pemilik.
     */
    public function restore($id)
    {
        DB::transaction(function () use ($id) {
            $store = Store::onlyTrashed()
                ->with('user')
                ->findOrFail($id);

            // Pulihkan toko.
            $store->restore();

            // Aktifkan kembali akun pemilik.
            if ($store->user) {
                $store->user->update([
                    'is_active' => 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.stores.archived')
            ->with('success', 'Toko berhasil dipulihkan dan akun pemilik berhasil diaktifkan kembali.');
    }
}
