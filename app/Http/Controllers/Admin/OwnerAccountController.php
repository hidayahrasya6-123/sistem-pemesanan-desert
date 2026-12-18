<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerAccountController extends Controller
{
    // Menampilkan daftar akun pemilik toko dan fitur pencarian
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $query = User::where('role', 'pemilik_toko');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $keyword = '%' . mb_strtolower($search) . '%';

                $q->whereRaw('LOWER(name) LIKE ?', [$keyword])
                  ->orWhereRaw('LOWER(email) LIKE ?', [$keyword]);
            });
        }

        $owners = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.owners.index', compact('owners', 'search'));
    }

    // Menampilkan detail akun pemilik toko beserta toko yang dimiliki
    public function show($id)
    {
        $owner = User::with('stores')
            ->where('role', 'pemilik_toko')
            ->findOrFail($id);

        return view('admin.owners.show', compact('owner'));
    }

    // Mengaktifkan atau menonaktifkan akun pemilik toko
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
