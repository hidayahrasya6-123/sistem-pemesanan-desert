<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        // Memeriksa email dan password.
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->withInput($request->only('email'));
        }

        $user = Auth::user();

        // Memastikan akun masih aktif.
        if (!$user->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($user->role === 'pemilik_toko') {
                $message = 'Akun pemilik toko Anda sedang dinonaktifkan oleh Admin. Silakan hubungi Admin untuk informasi lebih lanjut.';
            } elseif ($user->role === 'pelanggan') {
                $message = 'Akun pelanggan Anda sedang dinonaktifkan. Silakan hubungi Admin.';
            } else {
                $message = 'Akun Admin Anda sedang dinonaktifkan. Silakan hubungi administrator sistem.';
            }

            return back()
                ->withErrors([
                    'account_status' => $message,
                ])
                ->withInput($request->only('email'));
        }

        // Memperbarui session setelah login berhasil.
        $request->session()->regenerate();

        // LOGIN ADMIN
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // LOGIN PEMILIK TOKO
        if ($user->role === 'pemilik_toko') {
            return redirect()->route('pemilik.dashboard');
        }

        // LOGIN PELANGGAN
        if ($user->role === 'pelanggan') {
            return redirect()->intended('/beranda');
        }

        // Jika role tidak dikenali.
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Jenis akun tidak dikenali.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}