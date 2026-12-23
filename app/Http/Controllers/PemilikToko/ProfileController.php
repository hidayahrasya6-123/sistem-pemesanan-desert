<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Menampilkan profil
    public function index()
    {
        $user = Auth::user();

        return view('pemilik.profil.index', compact('user'));
    }

    // Menampilkan halaman edit profil
    public function edit()
    {
        $user = Auth::user();

        return view('pemilik.profil.edit', compact('user'));
    }

    // Memperbarui profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('pemilik.profil.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}