<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function getStore()
    {
        return Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();
    }

    // Menampilkan semua produk
    public function index()
    {
        $store = $this->getStore();

        $products = Product::where('store_id', $store->id)
            ->latest()
            ->get();

        return view('pemilik.produk.index', compact('products'));
    }

    // Menampilkan formulir tambah produk
    public function create()
    {
        $store = $this->getStore();

        $categories = Category::where('store_id', $store->id)
            ->orderBy('name')
            ->get();

        return view('pemilik.produk.create', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $store = $this->getStore();

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable|boolean',
        ]);

        if (!empty($validated['category_id'])) {
            Category::where('store_id', $store->id)
                ->findOrFail($validated['category_id']);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $validated['store_id'] = $store->id;
        $validated['is_available'] = $request->boolean('is_available');

        Product::create($validated);

        return redirect()
            ->route('pemilik.produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan formulir edit produk
    public function edit(Product $product)
    {
        $store = $this->getStore();

        abort_unless($product->store_id === $store->id, 403);

        $categories = Category::where('store_id', $store->id)
            ->orderBy('name')
            ->get();

        return view('pemilik.produk.edit', compact('product', 'categories'));
    }

    // Memperbarui produk
    public function update(Request $request, Product $product)
    {
        $store = $this->getStore();

        abort_unless($product->store_id === $store->id, 403);

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable|boolean',
        ]);

        if (!empty($validated['category_id'])) {
            Category::where('store_id', $store->id)
                ->findOrFail($validated['category_id']);
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');

        $product->update($validated);

        return redirect()
            ->route('pemilik.produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        $store = $this->getStore();

        abort_unless($product->store_id === $store->id, 403);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('pemilik.produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
