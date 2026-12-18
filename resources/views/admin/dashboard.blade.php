@extends('layouts.app')

@section('title', 'Dashboard Admin - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col relative overflow-hidden bg-slate-50 selection:bg-orange-500 selection:text-white">
    
    <!-- Latar Belakang: Gradasi Hangat + Pola Dot Grid Modern -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[520px] bg-gradient-to-b from-orange-100/60 via-amber-50/30 to-transparent blur-3xl opacity-80"></div>
        
        <svg class="absolute inset-0 w-full h-full opacity-[0.45]" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
            <defs>
                <pattern id="dot-pattern" width="24" height="24" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.3" class="fill-slate-400" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#dot-pattern)" />
        </svg>
    </div>

    <!-- Header Admin -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200 px-6 py-3 flex justify-between items-center z-10 shadow-sm relative">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-xl overflow-hidden bg-black p-1.5 flex items-center justify-center border border-slate-300 shadow-sm">
                <img src="{{ asset('images/logo.png') }}" alt="Reo Club Coffee" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="font-extrabold text-base tracking-tight text-slate-900 block leading-tight">REO CLUB COFFEE</span>
                <span class="text-[11px] font-bold text-orange-600 tracking-wider uppercase">Portal Manajemen Admin</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 text-xs font-bold bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-600 rounded-lg transition border border-slate-200 shadow-sm">
                Logout
            </button>
        </form>
    </header>

    <!-- Konten Dashboard Utama -->
    <main class="flex-1 flex flex-col items-center justify-center p-6 sm:p-10 z-10 relative">
        <div class="w-full max-w-4xl text-center">
            
            <!-- Logo Tengah Dominan -->
            <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-3xl bg-black p-3.5 mx-auto mb-4 shadow-2xl flex items-center justify-center border-2 border-orange-500/40 ring-8 ring-orange-500/10 transition-transform duration-300 hover:scale-105">
                <img src="{{ asset('images/logo.png') }}" alt="Reo Club Coffee" class="w-full h-full object-contain">
            </div>

            <!-- Label Pusat Kendali (Jarak Bawah mb-8 Langsung ke Grid Kartu) -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-100 border border-orange-200 text-orange-800 text-[11px] font-bold uppercase tracking-wider mb-8">
                <span class="w-1.5 h-1.5 rounded-full bg-orange-600 animate-pulse"></span>
                Pusat Kendali Kafe
            </div>

            <!-- 4 Kotak Menu Utama -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                
                <!-- 1. Menu Stok Bahan Baku -->
                <a href="{{ route('admin.stok.index') }}" 
                   class="wf-box p-7 sm:p-8 hover:border-orange-500 hover:shadow-xl transition-all duration-200 flex items-center gap-5 group bg-white/95 backdrop-blur-xs border-slate-200 rounded-2xl">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center shrink-0 group-hover:bg-orange-600 transition duration-200 shadow-sm">
                        <svg class="w-7 h-7 text-orange-600 group-hover:text-white transition duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-extrabold text-base text-slate-900 group-hover:text-orange-600 transition block mb-1">Mengelola Stok Bahan Baku</span>
                        <span class="text-xs text-slate-500 leading-relaxed block">Pantau persediaan gudang, penyesuaian stok biji kopi & takaran bahan</span>
                    </div>
                </a>

                <!-- 2. Menu Katalog Menu -->
                <a href="{{ route('admin.menu.index') }}" 
                   class="wf-box p-7 sm:p-8 hover:border-orange-500 hover:shadow-xl transition-all duration-200 flex items-center gap-5 group bg-white/95 backdrop-blur-xs border-slate-200 rounded-2xl">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center shrink-0 group-hover:bg-orange-600 transition duration-200 shadow-sm">
                        <svg class="w-7 h-7 text-orange-600 group-hover:text-white transition duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8ZM6 2v2M10 2v2M14 2v2" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-extrabold text-base text-slate-900 group-hover:text-orange-600 transition block mb-1">Mengelola Katalog Menu</span>
                        <span class="text-xs text-slate-500 leading-relaxed block">Atur harga minuman, kategori menu, dan formula racikan resep</span>
                    </div>
                </a>

                <!-- 3. Menu Laporan Transaksi -->
                <a href="{{ route('admin.laporan.index') }}" 
                   class="wf-box p-7 sm:p-8 hover:border-orange-500 hover:shadow-xl transition-all duration-200 flex items-center gap-5 group bg-white/95 backdrop-blur-xs border-slate-200 rounded-2xl">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center shrink-0 group-hover:bg-orange-600 transition duration-200 shadow-sm">
                        <svg class="w-7 h-7 text-orange-600 group-hover:text-white transition duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-extrabold text-base text-slate-900 group-hover:text-orange-600 transition block mb-1">Laporan Transaksi</span>
                        <span class="text-xs text-slate-500 leading-relaxed block">Audit omzet kafe, filter transaksi, ekspor Excel & cetak nota laporan</span>
                    </div>
                </a>

                <!-- 4. Menu Kelola Akun Kasir -->
                <a href="{{ route('admin.akun.index') }}" 
                   class="wf-box p-7 sm:p-8 hover:border-orange-500 hover:shadow-xl transition-all duration-200 flex items-center gap-5 group bg-white/95 backdrop-blur-xs border-slate-200 rounded-2xl">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center shrink-0 group-hover:bg-orange-600 transition duration-200 shadow-sm">
                        <svg class="w-7 h-7 text-orange-600 group-hover:text-white transition duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="font-extrabold text-base text-slate-900 group-hover:text-orange-600 transition block mb-1">Mengelola Akun Kasir</span>
                        <span class="text-xs text-slate-500 leading-relaxed block">Registrasi akun staf baru, kendali hak akses kasir, dan reset kata sandi</span>
                    </div>
                </a>

            </div>
        </div>
    </main>
</div>
@endsection