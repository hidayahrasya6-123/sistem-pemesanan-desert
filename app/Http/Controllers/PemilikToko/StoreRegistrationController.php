<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StoreRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StoreRegistrationController extends Controller
{
    public function create()
    {
        return view('pemilik.registrasi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'store_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'pemilik_toko',
                'is_active' => true,
            ]);

            StoreRegistration::create([
                'user_id' => $user->id,
                'store_name' => $validated['store_name'],
                'owner_name' => $validated['owner_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'description' => $validated['description'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('pemilik.registrasi')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan tunggu persetujuan Admin.');
    }
}
