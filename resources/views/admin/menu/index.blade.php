@extends('layouts.app')

@section('title', 'Manajemen Katalog Menu - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8FAFC]" 
     x-data="{ showSuccessModal: {{ session('success_modal') ? 'true' : 'false' }} }" 
     x-cloak>

    <!-- Header Seragam: Tombol Kembali Putih di Kiri + Judul Tanpa [Admin] -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Manajemen Katalog Menu</span>
        </div>
        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-3 py-1 rounded-full border border-orange-200 hidden sm:inline-block">
            Reo Club Coffee
        </span>
    </header>

    <main class="flex-1 p-6 sm:p-8 flex flex-col items-center">
        <div class="w-full max-w-5xl">
            
            <!-- Tombol Tambah Menu Baru -->
            <div class="mb-4 flex justify-start">
                <a href="{{ route('admin.menu.create') }}" class="wf-btn-dark px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5 shadow-sm">
                    + Tambah Menu Baru
                </a>
            </div>

            <!-- Tabel Daftar Menu Produk -->
            <div class="wf-box bg-white overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-300 font-bold text-slate-800">
                            <th class="p-3 border-r border-slate-200">Nama Menu</th>
                            <th class="p-3 border-r border-slate-200 w-32">Kategori</th>
                            <th class="p-3 border-r border-slate-200 text-right w-32">Harga (Rp)</th>
                            <th class="p-3 border-r border-slate-200">Komposisi Resep</th>
                            <th class="p-3 border-r border-slate-200 text-center w-28">Status</th>
                            <th class="p-3 text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($menus as $m)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 border-r border-slate-200 font-bold text-slate-900">
                                    {{ $m->namaMenu }}
                                    @if(!$m->status_aktif)
                                        <span class="ml-1 text-[10px] text-slate-400 font-normal italic">(Dinonaktifkan)</span>
                                    @endif
                                </td>
                                <td class="p-3 border-r border-slate-200 text-slate-600 font-medium">
                                    {{ $m->kategori }}
                                </td>
                                <td class="p-3 border-r border-slate-200 text-right font-extrabold text-slate-900">
                                    {{ number_format($m->harga, 0, ',', '.') }}
                                </td>
                                <td class="p-3 border-r border-slate-200 text-slate-600 text-[11px]">
                                    @forelse($m->resep as $r)
                                        <div>• {{ $r->bahanBaku->nama_Bahan ?? 'Bahan terhapus' }} ({{ $r->jumlah }} {{ $r->bahanBaku->satuan ?? '' }})</div>
                                    @empty
                                        <span class="text-slate-400 italic">Belum ada resep</span>
                                    @endforelse
                                </td>
                                <td class="p-3 border-r border-slate-200 text-center">
                                    @if($m->is_available && $m->status_aktif)
                                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 font-bold text-[10px] rounded-full border border-emerald-300">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-red-100 text-red-800 font-bold text-[10px] rounded-full border border-red-300">
                                            Kosong
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    <a href="{{ route('admin.menu.edit', $m->menuID) }}" class="wf-btn-light px-3 py-1 text-[11px] font-bold inline-block hover:border-orange-500">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400 text-xs italic">
                                    Belum ada menu yang didaftarkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- POP-UP MODAL BERHASIL -->
    <div x-show="showSuccessModal" 
         class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
         x-transition>
        <div class="wf-box bg-white w-full max-w-sm p-6 text-center shadow-2xl relative"
             @click.away="showSuccessModal = false">
            <div class="w-12 h-12 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-600 mx-auto flex items-center justify-center font-extrabold text-xl mb-3">
                ✓
            </div>
            <h3 class="font-extrabold text-base text-slate-900 mb-1">Berhasil!</h3>
            <p class="text-xs text-slate-600 mb-6 leading-relaxed">
                Data berhasil disimpan.<br>Perubahan telah tercatat pada sistem.
            </p>
            <button type="button" @click="showSuccessModal = false" class="wf-btn-dark w-full py-2.5 text-xs font-bold uppercase">
                OKE
            </button>
        </div>
    </div>
</div>
@endsection