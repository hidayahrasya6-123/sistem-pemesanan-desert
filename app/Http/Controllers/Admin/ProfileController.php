<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = auth()->user();

        return view('admin.profile.index', compact('admin'));
    }

    public function edit()
    {
        $admin = auth()->user();

        return view('admin.profile.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        // Perbarui nama dan email admin.
        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        // Password hanya diperbarui jika kolom diisi.
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        // Kembali ke halaman profil dengan pesan sukses.
        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }
}
