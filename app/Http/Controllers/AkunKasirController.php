<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AkunKasirController extends Controller
{
    // Wireframe 8: Daftar Akun Kasir / Staf
    public function index()
    {
        // Menampilkan daftar user dengan peran Kasir
        $users = User::where('role', 'kasir')
            ->orderBy('userID', 'asc')
            ->get();

        return view('admin.akun.index', compact('users'));
    }

    // Frame 16 (Mode Tambah Baru): Form Tambah Akun Kasir Baru
    public function create()
    {
        return view('admin.akun.form', [
            'isEdit' => false,
            'user' => new User([
                'role' => 'kasir',
                'status_akun' => 'Aktif',
            ]),
        ]);
    }

    // Simpan Akun Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,kasir',
            'status_akun' => 'required|in:Aktif,Nonaktif',
        ], [
            'username.unique' => 'Username ini sudah digunakan oleh staf lain.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password baru.',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => strtolower(trim($request->username)),
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status_akun' => $request->status_akun,
        ]);

        // Memicu Pop-up Frame 20 Berhasil
        return redirect()->route('admin.akun.index')->with('success_modal', true);
    }

    // Frame 16 (Mode Edit): Form Edit Akun Staf
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.akun.form', [
            'isEdit' => true,
            'user' => $user,
        ]);
    }

    // Update Data Akun Kasir
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->userID . ',userID',
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,kasir',
            'status_akun' => 'required|in:Aktif,Nonaktif',
        ], [
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->nama = $request->nama;
        $user->username = strtolower(trim($request->username));
        $user->role = $request->role;
        $user->status_akun = $request->status_akun;

        // Hanya perbarui kata sandi jika diisi oleh Admin
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.akun.index')->with('success_modal', true);
    }
}