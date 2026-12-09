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

        // Mengambil data toko
        $query = Store::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $stores = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.stores.index', compact(
            'stores',
            'totalStores',
            'approvedStores',
            'pendingStores'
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
