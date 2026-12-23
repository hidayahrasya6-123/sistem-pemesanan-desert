<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    private function getStore()
    {
        return Store::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->firstOrFail();
    }

    public function index()
    {
        $store = $this->getStore();

        $categories = Category::where('store_id', $store->id)
            ->withCount('products')
            ->latest()
            ->get();

        return view('pemilik.kategori.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $store = $this->getStore();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['store_id'] = $store->id;

        Category::create($validated);

        return redirect()->route('pemilik.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        $store = $this->getStore();

        abort_unless($category->store_id === $store->id, 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('pemilik.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $store = $this->getStore();

        abort_unless($category->store_id === $store->id, 403);

        $category->delete();

        return redirect()->route('pemilik.kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}