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
     * Mengarahkan halaman daftar toko lama
     * ke halaman Manajemen Toko.
     */
    public function index(Request $request)
    {
        return redirect()->route('admin.manajemen-toko.index', [
            'tab' => 'stores',
            'search' => $request->input('search'),
        ]);
    }

    /**
     * Mengarahkan halaman arsip lama
     * ke tab Arsip Manajemen Toko.
     */
    public function archived(Request $request)
    {
        return redirect()->route('admin.manajemen-toko.index', [
            'tab' => 'archived',
            'search' => $request->input('search'),
        ]);
    }

    /**
     * Menampilkan detail toko.
     */
    public function show($id)
    {
        $store = Store::with('user')->findOrFail($id);

        return view('admin.manajemen-toko.show', compact('store'));
    }

    /**
     * Menampilkan halaman edit toko.
     */
    public function edit($id)
    {
        $store = Store::with('user')->findOrFail($id);

        return view('admin.manajemen-toko.edit', compact('store'));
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

        DB::transaction(function () use ($store, $validated) {

            // Membuat slug baru jika nama toko berubah.
            if ($store->store_name !== $validated['store_name']) {

                $baseSlug = Str::slug($validated['store_name']);
                $baseSlug = $baseSlug ?: 'toko';

                $slug = $baseSlug;
                $number = 1;

                while (
                    Store::withTrashed()
                        ->where('slug', $slug)
                        ->where('id', '!=', $store->id)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $number;
                    $number++;
                }

                $validated['slug'] = $slug;
            }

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
            ->route('admin.manajemen-toko.index', [
                'tab' => 'stores',
            ])
            ->with('success', 'Informasi toko berhasil diperbarui.');
    }

    /**
     * Mengarsipkan toko.
     */
    public function archive($id)
    {
        DB::transaction(function () use ($id) {

            $store = Store::findOrFail($id);

            // Mengarsipkan toko menggunakan SoftDeletes.
            // Produk dan riwayat pesanan tidak dihapus permanen.
            $store->delete();

            // Menonaktifkan akun pemilik.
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
            ->route('admin.manajemen-toko.index', [
                'tab' => 'archived',
            ])
            ->with('success', 'Toko berhasil diarsipkan.');
    }

    /**
     * Menangani route arsip melalui method destroy.
     */
    public function destroy($id)
    {
        return $this->archive($id);
    }

    /**
     * Memulihkan toko dari arsip.
     */
    public function restore($id)
    {
        DB::transaction(function () use ($id) {

            $store = Store::onlyTrashed()->findOrFail($id);

            // Memulihkan toko.
            $store->restore();

            // Mengaktifkan kembali akun pemilik.
            // Catatan: bagian ini perlu disesuaikan jika status
            // aktif/nonaktif akun dikelola secara terpisah oleh admin.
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
            ->route('admin.manajemen-toko.index', [
                'tab' => 'stores',
            ])
            ->with('success', 'Toko berhasil dipulihkan.');
    }
}