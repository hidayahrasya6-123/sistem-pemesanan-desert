<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    private function getStore()
    {
        return Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();
    }

    // HALAMAN INFORMASI TOKO
    public function index()
    {
        $store = $this->getStore();

        return view('pemilik.toko.index', compact('store'));
    }

    // HALAMAN EDIT INFORMASI TOKO
    public function edit()
    {
        $store = $this->getStore();

        return view('pemilik.toko.edit', compact('store'));
    }

    // SIMPAN PERUBAHAN INFORMASI TOKO
    public function update(Request $request)
    {
        $store = $this->getStore();

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'shipping_fee' => 'required|numeric|min:0|max:9999999999.99',

            'bank_name' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',

            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['store_name'])
            . '-' . $store->id;

        if ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('stores/logo', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($store->banner) {
                Storage::disk('public')->delete($store->banner);
            }

            $validated['banner'] = $request->file('banner')
                ->store('stores/banner', 'public');
        }

        if ($request->hasFile('qris_image')) {
            if ($store->qris_image) {
                Storage::disk('public')->delete($store->qris_image);
            }

            $validated['qris_image'] = $request->file('qris_image')
                ->store('stores/qris', 'public');
        }

        $store->update($validated);

        return redirect()
            ->route('pemilik.toko.index')
            ->with('success', 'Informasi toko dan pembayaran berhasil diperbarui!');
    }
}
