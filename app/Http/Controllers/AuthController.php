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
            'role' => 'required|in:admin,pemilik_toko',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->withInput($request->only('email', 'role'));
        }

        $user = Auth::user();

        // Memastikan jenis akun sesuai pilihan login.
        if ($user->role !== $request->role) {
            Auth::logout();

            return back()
                ->withErrors([
                    'email' => 'Jenis akun tidak sesuai dengan akun yang terdaftar.',
                ])
                ->withInput($request->only('email', 'role'));
        }

        // Memastikan akun masih aktif.
        if (!$user->is_active) {
            Auth::logout();

            $message = $user->role === 'pemilik_toko'
                ? 'Akun pemilik toko Anda sedang dinonaktifkan oleh Admin. Toko Anda juga telah diarsipkan sehingga sementara waktu tidak dapat diakses. Silakan hubungi Admin untuk informasi lebih lanjut.'
                : 'Akun Admin Anda sedang dinonaktifkan. Silakan hubungi administrator sistem.';

            return back()
                ->withErrors([
                    'account_status' => $message,
                ])
                ->withInput($request->only('email', 'role'));
        }

        // Perbarui session setelah login berhasil.
        $request->session()->regenerate();

        // Arahkan sesuai jenis akun.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('pemilik.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
