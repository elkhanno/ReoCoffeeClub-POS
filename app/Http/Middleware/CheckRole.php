<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Memeriksa apakah user yang login memiliki role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login.pilih')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // 2. Cek apakah status akun diblokir/nonaktif (Syarat SKPL & Frame 16)
        if ($user->status_akun !== 'Aktif') {
            Auth::logout();
            return redirect()->route('login.pilih')->with('error', 'Akun Anda berstatus Nonaktif. Hubungi Admin.');
        }

        // 3. Cek kesesuaian role
        if ($user->role !== $role) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}