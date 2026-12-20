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
     * Menampilkan daftar toko.
     */
    public function index(Request $request)
    {
        $totalStores = Store::count();

        $approvedStores = Store::where('status', 'approved')->count();

        $pendingStores = Store::where('status', 'pending')->count();

        $archivedStores = Store::onlyTrashed()->count();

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
            'archivedStores',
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
     * Menampilkan halaman edit toko.
     */
    public function edit($id)
    {
        $store = Store::with('user')->findOrFail($id);

        return view('admin.stores.edit', compact('store'));
    }

    /**
     * Memperbarui informasi toko dan nama akun pemilik.
     */
    public function update(Request $request, $id)
    {
        $store = Store::with('user')->findOrFail($id);

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($store, $validated) {

            // Memperbarui slug berdasarkan nama toko.
            $validated['slug'] = Str::slug($validated['store_name']);

            // Memperbarui informasi pada tabel stores.
            $store->update($validated);

            // Memperbarui nama pemilik pada tabel users.
            if ($store->user_id) {
                DB::table('users')
                    ->where('id', $store->user_id)
                    ->update([
                        'name' => $validated['owner_name'],
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.stores.show', $store->id)
            ->with(
                'success',
                'Informasi toko dan nama akun pemilik berhasil diperbarui.'
            );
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
     * Mengarsipkan toko sekaligus menonaktifkan akun pemilik.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $store = Store::with('user')->findOrFail($id);

            $store->delete();

            if ($store->user_id) {
                DB::table('users')
                    ->where('id', $store->user_id)
                    ->update([
                        'is_active' => 0,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.stores.index')
            ->with(
                'success',
                'Toko berhasil diarsipkan dan akun pemilik otomatis dinonaktifkan. Data produk dan riwayat pesanan tetap tersimpan.'
            );
    }

    /**
     * Memulihkan toko sekaligus mengaktifkan akun pemilik.
     */
    public function restore($id)
    {
        DB::transaction(function () use ($id) {

            $store = Store::onlyTrashed()->findOrFail($id);

            $store->restore();

            if ($store->user_id) {
                DB::table('users')
                    ->where('id', $store->user_id)
                    ->update([
                        'is_active' => 1,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('admin.stores.archived')
            ->with(
                'success',
                'Toko berhasil dipulihkan dan akun pemilik otomatis diaktifkan kembali.'
            );
    }
}
