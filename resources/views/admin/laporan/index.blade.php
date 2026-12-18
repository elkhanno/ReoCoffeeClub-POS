@extends('layouts.app')

@section('title', 'Laporan Transaksi - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8FAFC]" 
     x-data="{ modalCetak: false }" 
     x-cloak>

    <!-- Header Seragam: Tombol Kembali Putih di Kiri + Judul Tanpa [Admin] -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between print:hidden shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Laporan Transaksi Penjualan</span>
        </div>
        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-3 py-1 rounded-full border border-orange-200 hidden sm:inline-block">
            Reo Club Coffee
        </span>
    </header>

    <!-- ======================================================== -->
    <!-- KOP RESMI LAPORAN (HANYA MUNCUL SAAT DICETAK KE KERTAS / PDF) -->
    <!-- ======================================================== -->
    <div class="hidden print:block mb-6 pb-4 border-b-2 border-black">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-black tracking-wider uppercase text-black">REO CLUB COFFEE</h1>
                <p class="text-xs text-slate-700 font-medium">Spesialis Kopi & Minuman Kafe Modern</p>
                <p class="text-[11px] text-slate-600">Jl. Rungkut Madya No. 1, Surabaya, Jawa Timur</p>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold text-sm uppercase tracking-wide">Laporan Penjualan</div>
                <div class="text-slate-600 text-[11px] mt-0.5">Tanggal Cetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
                <div class="text-slate-600 text-[11px]">Dicetak oleh: {{ Auth::user()->nama }} (Admin)</div>
            </div>
        </div>

        <!-- Ringkasan Singkat Tercetak -->
        <div class="mt-4 pt-3 border-t border-dashed border-slate-400 grid grid-cols-3 gap-2 text-xs">
            <div><strong>Total Transaksi:</strong> {{ $totalTransaksi }} Pesanan</div>
            <div><strong>Transaksi Lunas:</strong> {{ $totalLunas }} | <strong>Batal:</strong> {{ $totalBatal }}</div>
            <div class="text-right font-bold text-sm">
                Total Omzet: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- KONTEN UTAMA LAYAR WEB                                  -->
    <!-- ======================================================== -->
    <main class="flex-1 p-6 sm:p-8 flex flex-col items-center">
        <div class="w-full max-w-5xl">
            
            <!-- PANEL ATAS: Filter & Ringkasan (Disembunyikan Saat Print) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6 print:hidden">
                
                <!-- Panel Filter Multi-Kriteria -->
                <form action="{{ route('admin.laporan.index') }}" method="GET" class="md:col-span-2 wf-box p-5 bg-white shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-bold text-slate-900 mb-3 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                            </svg>
                            Filter Riwayat Transaksi
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="w-full p-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Akhir</label>
                                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full p-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Staf Kasir</label>
                                <select name="kasir_id" class="w-full p-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500">
                                    <option value="semua">Semua Kasir</option>
                                    @foreach($kasirList as $k)
                                        <option value="{{ $k->userID }}" {{ request('kasir_id') == $k->userID ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Pembayaran</label>
                                <select name="status" class="w-full p-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500">
                                    <option value="semua">Semua Status</option>
                                    <option value="Dibayar" {{ request('status') === 'Dibayar' ? 'selected' : '' }}>Lunas</option>
                                    <option value="Dibatalkan" {{ request('status') === 'Dibatalkan' ? 'selected' : '' }}>Batal</option>
                                    <option value="Menunggu Pembayaran" {{ request('status') === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Metode Bayar</label>
                                <select name="metode" class="w-full p-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-orange-500">
                                    <option value="semua">Semua Metode</option>
                                    <option value="Tunai" {{ request('metode') === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="QRIS" {{ request('metode') === 'QRIS' ? 'selected' : '' }}>QRIS</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <a href="{{ route('admin.laporan.index') }}" class="px-3 py-2 text-xs font-bold text-slate-600 hover:text-black">
                            Reset Filter
                        </a>
                        <button type="submit" class="wf-btn-dark px-5 py-2 text-xs font-bold uppercase tracking-wider">
                            Terapkan Filter
                        </button>
                    </div>
                </form>

                <!-- Panel Ringkasan Finansial Modern -->
                <div class="wf-box p-5 bg-white shadow-sm flex flex-col justify-between border-t-4 border-t-orange-600">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Pendapatan Bersih</div>
                        <div class="text-2xl font-black text-slate-900 mb-4">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>

                        <div class="space-y-2 border-t border-slate-100 pt-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Total Transaksi:</span>
                                <span class="font-bold text-slate-800">{{ $totalTransaksi }} Pesanan</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Transaksi Lunas:</span>
                                <span class="font-bold text-emerald-600">{{ $totalLunas }} Sukses</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Transaksi Batal:</span>
                                <span class="font-bold text-red-500">{{ $totalBatal }} Dibatalkan</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400 italic">
                        *Pesanan dibatalkan otomatis tidak dihitung ke omzet.
                    </div>
                </div>

            </div>

            <!-- ======================================================== -->
            <!-- TABEL TRANSAKSI (Didesain Pas untuk Layar & Kertas A4)   -->
            <!-- ======================================================== -->
            <div class="print-table-container wf-box bg-white overflow-hidden shadow-sm mb-3">
                <table class="report-table w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-300 font-bold text-slate-800">
                            <th class="p-3 border-r border-slate-200 w-36">Tanggal / Waktu</th>
                            <th class="p-3 border-r border-slate-200 w-28">ID Transaksi</th>
                            <th class="p-3 border-r border-slate-200">Kasir</th>
                            <th class="p-3 border-r border-slate-200 w-24">Metode</th>
                            <th class="p-3 border-r border-slate-200 text-center w-28">Status</th>
                            <th class="p-3 text-right w-36">Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($transaksis as $trx)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3 border-r border-slate-200 font-medium text-slate-700">
                                    {{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') }}
                                </td>
                                <td class="p-3 border-r border-slate-200 font-bold text-slate-900">
                                    {{ $trx->kode_transaksi }}
                                </td>
                                <td class="p-3 border-r border-slate-200 font-medium text-slate-800">
                                    {{ $trx->user->nama ?? '-' }}
                                </td>
                                <td class="p-3 border-r border-slate-200 font-semibold text-slate-700">
                                    {{ $trx->metode ?? '-' }}
                                </td>
                                <td class="p-3 border-r border-slate-200 text-center">
                                    @if($trx->status === 'Dibayar')
                                        <span class="status-badge px-2.5 py-0.5 bg-emerald-100 text-emerald-800 font-extrabold text-[10px] rounded-full border border-emerald-300">
                                            LUNAS
                                        </span>
                                    @elseif($trx->status === 'Menunggu Pembayaran')
                                        <span class="status-badge px-2.5 py-0.5 bg-amber-100 text-amber-800 font-extrabold text-[10px] rounded-full border border-amber-300">
                                            MENUNGGU
                                        </span>
                                    @else
                                        <span class="status-badge px-2.5 py-0.5 bg-red-100 text-red-800 font-extrabold text-[10px] rounded-full border border-red-300">
                                            BATAL
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-right font-extrabold {{ $trx->status === 'Dibatalkan' ? 'line-through text-slate-400' : 'text-slate-900' }}">
                                    {{ number_format($trx->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400 text-xs italic">
                                    Tidak ada data transaksi yang cocok dengan filter yang diterapkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- ======================================================== -->
            <!-- LEMBAR TANDA TANGAN (HANYA MUNCUL DI PRINT KERTAS / PDF) -->
            <!-- ======================================================== -->
            <div class="hidden print:block mt-8 pt-4">
                <div class="flex justify-between items-end">
                    <div class="text-[11px] text-slate-500 italic">
                        *Laporan ini dicetak secara otomatis dari Sistem POS Reo Club Coffee.
                    </div>
                    <div class="text-center w-64">
                        <div class="text-xs mb-1">Surabaya, {{ now()->format('d F Y') }}</div>
                        <div class="text-xs font-bold mb-16">Pemilik / Manajer Operasional</div>
                        <div class="border-b border-black w-48 mx-auto"></div>
                        <div class="text-[11px] text-slate-600 mt-1">( .................................................... )</div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- DUA TOMBOL AKSI: EXCEL & CETAK PDF (Disembunyikan Saat Print) -->
            <!-- ======================================================== -->
            <div class="flex justify-end items-center gap-3 mt-6 print:hidden">
                
                <!-- TOMBOL 1: EXPORT EXCEL (Warna Hijau Spreadsheet Modern) -->
                <a href="{{ route('admin.laporan.export', request()->all()) }}" 
                   class="px-5 py-2.5 text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition shadow-sm hover:shadow flex items-center gap-2">
                    <!-- Ikon Spreadsheet Vektor -->
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                    </svg>
                    <span>EXPORT EXCEL</span>
                </a>

                <!-- TOMBOL 2: CETAK LAPORAN (Memicu Modal Frame 18) -->
                <button type="button" 
                        @click="modalCetak = true" 
                        class="wf-btn-dark px-6 py-2.5 text-xs font-bold tracking-wider uppercase shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.04-.37-2.12-.37-3.229 0-5.523 4.477-10 10-10 5.522 0 10 4.477 10 10 0 1.109-.13 2.189-.37 3.229M6.72 13.829a8.966 8.966 0 0 0-4.72 7.671h20a8.966 8.966 0 0 0-4.72-7.671M6.72 13.829A8.98 8.98 0 0 1 12 11.5c1.986 0 3.82.64 5.28 1.829" />
                    </svg>
                    <span>CETAK LAPORAN (PDF)</span>
                </button>
            </div>

        </div>
    </main>

    <!-- POP-UP MODAL KONFIRMASI CETAK (Frame 18) -->
    <div x-show="modalCetak" 
         class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
         x-transition>
        <div class="wf-box bg-white w-full max-w-sm p-6 text-center shadow-2xl relative"
             @click.away="modalCetak = false">
            
            <div class="w-12 h-12 rounded-full bg-orange-50 border border-orange-200 text-orange-600 mx-auto flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.04-.37-2.12-.37-3.229 0-5.523 4.477-10 10-10 5.522 0 10 4.477 10 10 0 1.109-.13 2.189-.37 3.229M6.72 13.829a8.966 8.966 0 0 0-4.72 7.671h20a8.966 8.966 0 0 0-4.72-7.671" />
                </svg>
            </div>

            <h3 class="font-extrabold text-base text-slate-900 mb-1">Cetak Laporan Transaksi?</h3>
            <p class="text-xs text-slate-600 mb-6 leading-relaxed">
                Format laporan akan disesuaikan secara otomatis agar pas dengan ukuran kertas standar A4/PDF.
            </p>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" 
                        @click="modalCetak = false" 
                        class="wf-btn-light py-2 text-xs font-bold">
                    BATAL
                </button>
                <button type="button" 
                        @click="modalCetak = false; setTimeout(() => window.print(), 300)" 
                        class="wf-btn-dark py-2 text-xs font-bold uppercase">
                    YA, CETAK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- STYLE KHUSUS PRINT CETAK AGAR TIDAK TERPOTONG & RAPI      -->
<!-- ======================================================== -->
<style>
@media print {
    /* 1. Atur Ukuran Lembar Kertas A4 Portrait */
    @page {
        size: A4 portrait;
        margin: 1.2cm 1cm;
    }

    /* 2. Reset Latar Belakang & Teks Hitam Pekat */
    html, body {
        background-color: #FFFFFF !important;
        color: #000000 !important;
        font-size: 10pt !important;
    }

    /* 3. Sembunyikan elemen web yang tidak perlu */
    header, form, .print\:hidden {
        display: none !important;
    }

    /* 4. Tampilkan Elemen Khusus Print */
    .print\:block {
        display: block !important;
    }

    /* 5. Hilangkan border kotak web yang melengkung */
    .print-table-container, .wf-box {
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
    }

    /* 6. Tabel Cetak Formal Akuntansi (100% Pas Lebar Kertas) */
    table.report-table {
        width: 100% !important;
        border-collapse: collapse !important;
        page-break-inside: auto;
    }

    table.report-table tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    table.report-table th, 
    table.report-table td {
        border: 1px solid #334155 !important; /* Garis tabel hitam rapi */
        padding: 6px 8px !important;
        font-size: 9pt !important;
        color: #000000 !important;
    }

    table.report-table th {
        background-color: #F1F5F9 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        font-weight: 800 !important;
        text-transform: uppercase;
    }

    /* Status Badge Cetak */
    .status-badge {
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        font-weight: 800 !important;
        color: #000000 !important;
    }
}
</style>
@endsection