@extends('layouts.app')

@section('title', 'Cetak Struk - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]">
    <!-- Header Layar -->
    <header class="wf-box border-t-0 border-l-0 border-r-0 bg-white px-6 py-3 flex items-center justify-between print:hidden">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.pos') }}" class="text-xs font-bold hover:underline">&larr; Kembali ke POS</a>
            <span class="font-bold text-sm">| Preview Nota Pembayaran</span>
        </div>
        <span class="text-xs font-semibold text-green-700 bg-green-50 px-3 py-1 border border-green-600">
            Status: LUNAS
        </span>
    </header>

    <main class="flex-1 p-6 flex flex-col items-center justify-center">
        <!-- Kertas Struk Thermal Kasir (Wireframe 11) -->
        <div class="wf-box w-full max-w-[340px] bg-white p-6 font-receipt text-xs border-dashed border-2 border-black shadow-lg relative">
            <div class="text-center font-bold text-sm tracking-wider mb-0.5">REO CLUB COFFEE</div>
            <div class="text-center text-[10px] text-zinc-600 mb-4">
                Jl. Contoh Alamat No. 123<br>Surabaya
            </div>

            <div class="border-b border-dashed border-black mb-2"></div>

            <div class="flex justify-between text-[11px] mb-1">
                <span>{{ $transaksi->kode_transaksi }}</span>
                <span>{{ $transaksi->tanggal }}</span>
            </div>
            <div class="text-[11px] mb-2">Kasir: {{ $transaksi->user->nama }}</div>

            <div class="border-b border-dashed border-black mb-3"></div>

            <!-- List Menu yang Dibeli -->
            <div class="space-y-1.5 mb-3">
                @foreach($transaksi->detailTransaksi as $item)
                    <div class="flex justify-between">
                        <span>{{ $item->kuantitas }}x {{ $item->menu->namaMenu }}</span>
                        <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-b border-dashed border-black mb-3"></div>

            <!-- Total, Bayar, Kembalian -->
            <div class="flex justify-between font-bold text-sm mb-1">
                <span>TOTAL</span>
                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-[11px] mb-0.5">
                <span>BAYAR ({{ strtoupper($transaksi->metode) }})</span>
                <span>Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-[11px] mb-3">
                <span>KEMBALIAN</span>
                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>

            <div class="border-b border-dashed border-black mb-4"></div>

            <div class="text-center font-bold text-xs tracking-widest">-- LUNAS --</div>
            <div class="text-center text-[10px] text-zinc-500 mt-1">Terima kasih atas kunjungannya</div>
        </div>

        <!-- Tombol Cetak (Wireframe 11) -->
        <div class="mt-6 flex gap-3 print:hidden">
            <a href="{{ route('kasir.pos') }}" class="wf-btn-light px-6 py-2.5 text-xs font-bold">
                SELESAI / TRANSAKSI BARU
            </a>
            <button type="button" onclick="window.print()" class="wf-btn-dark px-8 py-2.5 text-xs font-bold flex items-center gap-2">
                🖨️ PRINT STRUK SEKARANG
            </button>
        </div>
    </main>
</div>
@endsection