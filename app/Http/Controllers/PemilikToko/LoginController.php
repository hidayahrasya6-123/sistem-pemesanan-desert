<?php

namespace App\Http\Controllers\PemilikToko;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('pemilik.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role !== 'pemilik_toko') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun ini bukan akun Pemilik Toko.',
                ])->onlyInput('email');
            }

            if (!$user->is_active) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun kamu belum aktif. Silakan hubungi Admin.',
                ])->onlyInput('email');
            }

            $store = $user->stores()
                ->where('status', 'approved')
                ->first();

            if (!$store) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Toko kamu belum disetujui oleh Admin Utama.',
                ])->onlyInput('email');
            }

            return redirect()->route('pemilik.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pemilik.login');
    }
}
