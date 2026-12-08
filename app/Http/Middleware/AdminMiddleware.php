<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Pastikan pengguna memiliki role admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman Admin.');
        }

        // Pastikan akun admin aktif
        if (!Auth::user()->is_active) {
            Auth::logout();

            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        return $next($request);
    }
}
