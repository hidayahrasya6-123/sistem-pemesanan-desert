<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        // Menghitung jumlah seluruh toko
        $totalStores = Store::count();

        // Menghitung toko yang sudah disetujui
        $approvedStores = Store::where('status', 'approved')->count();

        // Menghitung toko yang masih menunggu
        $pendingStores = Store::where('status', 'pending')->count();

        // Mengambil kata kunci pencarian
        $search = trim($request->input('search', ''));

        // Mengambil data toko beserta pemiliknya
        $query = Store::with('user');

        // Pencarian berdasarkan nama toko, nama pemilik, atau nomor telepon
        if ($search !== '') {
            $keyword = '%' . mb_strtolower($search) . '%';

            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(store_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(owner_name) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$keyword]);
            });
        }

        // Mengurutkan dan membatasi 10 data per halaman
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

    public function show($id)
    {
        $store = Store::with('user')->findOrFail($id);

        return view('admin.stores.show', compact('store'));
    }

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

    public function destroy($id)
    {
        $store = Store::findOrFail($id);

        $store->delete();

        return redirect()
            ->route('admin.stores.index')
            ->with('success', 'Data toko berhasil dihapus.');
    }
}
