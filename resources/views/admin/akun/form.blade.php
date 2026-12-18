@extends('layouts.app')

@section('title', 'Form Kelola Akun Kasir - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]">

    <!-- Header Seragam -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.akun.index') }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Form {{ $isEdit ? 'Edit' : 'Tambah' }} Akun Kasir</span>
        </div>
        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-3 py-1 rounded-full border border-orange-200 hidden sm:inline-block">
            Reo Club Coffee
        </span>
    </header>

    <main class="flex-1 p-8 flex flex-col items-center">
        <div class="w-full max-w-4xl">

            @if($errors->any())
                <div class="bg-red-50 border-2 border-red-500 text-red-700 text-xs p-3 mb-6 font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ $isEdit ? route('admin.akun.update', $user->userID) : route('admin.akun.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- PANEL KIRI (2 Kolom): Formulir Input Akun (Frame 16) -->
                    <div class="md:col-span-2 space-y-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                            <input type="text" 
                                   name="nama" 
                                   value="{{ old('nama', $user->nama) }}" 
                                   placeholder="Masukkan nama lengkap" 
                                   required 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Username</label>
                            <input type="text" 
                                   name="username" 
                                   value="{{ old('username', $user->username) }}" 
                                   placeholder="Masukkan username" 
                                   required 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">
                                Password {{ $isEdit ? '(Kosongkan jika tidak ingin mengubah password)' : '' }}
                            </label>
                            <input type="password" 
                                   name="password" 
                                   placeholder="Masukkan password" 
                                   {{ $isEdit ? '' : 'required' }} 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Konfirmasi Password</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   placeholder="Masukkan kembali password" 
                                   {{ $isEdit ? '' : 'required' }} 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold mb-1">Role</label>
                                <select name="role" class="wf-box w-full p-2.5 text-xs focus:outline-none">
                                    <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1">Status Akun</label>
                                <select name="status_akun" class="wf-box w-full p-2.5 text-xs focus:outline-none">
                                    <option value="Aktif" {{ old('status_akun', $user->status_akun) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ old('status_akun', $user->status_akun) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- PANEL KANAN (1 Kolom): Kotak Informasi Peraturan Akun (Sesuai Frame 16) -->
                    <div class="wf-box p-5 bg-zinc-50 flex flex-col justify-between shadow-sm h-fit">
                        <div>
                            <h4 class="font-bold text-xs border-b border-zinc-300 pb-2 mb-3">Informasi</h4>
                            <ul class="text-xs text-zinc-600 space-y-2.5 list-disc list-inside leading-relaxed">
                                <li>Hanya Admin yang dapat mengelola akun kasir.</li>
                                <li>Username harus unik dan tidak boleh sama dengan akun lain.</li>
                                <li>Status nonaktif akan memblokir login ke sistem secara otomatis.</li>
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- Tombol Navigasi Bawah (Frame 16) -->
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-zinc-300">
                    <a href="{{ route('admin.akun.index') }}" class="wf-btn-light px-8 py-2 text-xs font-bold">
                        BATAL
                    </a>
                    <button type="submit" class="wf-btn-dark px-8 py-2 text-xs font-bold">
                        SIMPAN AKUN
                    </button>
                </div>
            </form>

        </div>
    </main>
</div>
@endsection