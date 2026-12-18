<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Wireframe 1: Layar Pemilihan Login
    public function index()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('kasir.pos');
        }
        return view('auth.pilih_login');
    }

    // Wireframe 2: Form Login Admin
    public function showLoginAdmin()
    {
        return view('auth.login_admin');
    }

    // Wireframe 3: Form Login Kasir
    public function showLoginKasir()
    {
        return view('auth.login_kasir');
    }

    // Proses Autentikasi
    public function loginProcess(Request $request, string $expectedRole)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek status aktif
            if ($user->status_akun !== 'Aktif') {
                Auth::logout();
                return back()->withErrors(['username' => 'Akun dinonaktifkan oleh Admin.']);
            }

            // Validasi apakah role akun sesuai pintu masuknya
            if ($user->role !== $expectedRole) {
                Auth::logout();
                return back()->withErrors(['username' => "Akun ini bukan terdaftar sebagai {$expectedRole}."]);
            }

            $request->session()->regenerate();

            return $expectedRole === 'admin' 
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('kasir.pos'));
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.pilih');
    }
}