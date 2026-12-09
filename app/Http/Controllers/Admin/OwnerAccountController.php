<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerAccountController extends Controller
{
    // Menampilkan daftar akun pemilik toko
    public function index(Request $request)
    {
        $query = User::where('role', 'pemilik_toko');

        // Pencarian berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $owners = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.owners.index', compact('owners'));
    }

    // Menampilkan detail akun pemilik toko
    public function show($id)
    {
        $owner = User::where('role', 'pemilik_toko')
            ->findOrFail($id);

        return view('admin.owners.show', compact('owner'));
    }

    // Mengaktifkan atau menonaktifkan akun
    public function toggleStatus($id)
    {
        $owner = User::where('role', 'pemilik_toko')
            ->findOrFail($id);

        $owner->update([
            'is_active' => !$owner->is_active,
        ]);

        $message = $owner->is_active
            ? 'Akun pemilik toko berhasil diaktifkan.'
            : 'Akun pemilik toko berhasil dinonaktifkan.';

        return back()->with('success', $message);
    }
}
