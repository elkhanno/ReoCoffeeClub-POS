@extends('layouts.app')

@section('title', 'Pembayaran QRIS - Reo Club Coffee')

@section('content')
<div class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
        
        <!-- Header Merchant QRIS -->
        <div class="bg-gradient-to-r from-orange-600 to-orange-500 p-6 text-white text-center relative">
            <div class="inline-block px-3 py-0.5 rounded-full bg-black/20 text-[10px] font-bold tracking-widest uppercase mb-2">
                QRIS Payment Gateway
            </div>
            <h1 class="text-lg font-black tracking-tight">REO CLUB COFFEE</h1>
            <p class="text-[11px] text-orange-100 mt-0.5">NMID: ID1020260030040 • Surabaya</p>
        </div>

        <div class="p-6">
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-3 rounded-xl mb-4 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($transaksi->status === 'Dibayar')
                <!-- Tampilan Setelah Pembayaran Berhasil di HP -->
                <div class="text-center py-6">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 border-2 border-emerald-300">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 mb-1">Pembayaran Berhasil!</h2>
                    <p class="text-xs text-slate-500 mb-5">
                        Terima kasih telah berbelanja di Reo Club Coffee. Struk sedang dicetak di meja kasir.
                    </p>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 text-left space-y-2 text-xs mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-500">No. Referensi</span>
                            <span class="font-bold text-slate-900">{{ $transaksi->kode_transaksi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Metode</span>
                            <span class="font-bold text-slate-900">QRIS Instan</span>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-2">
                            <span class="text-slate-500">Total Dibayar</span>
                            <span class="font-black text-emerald-600">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @elseif($transaksi->status === 'Dibatalkan')
                <!-- Tampilan Jika Transaksi Dibatalkan -->
                <div class="text-center py-8">
                    <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-3 font-black text-xl">
                        !
                    </div>
                    <h2 class="text-base font-extrabold text-slate-900 mb-1">Transaksi Dibatalkan</h2>
                    <p class="text-xs text-slate-500">Pesanan {{ $transaksi->kode_transaksi }} sudah dibatalkan oleh kasir.</p>
                </div>
            @else
                <!-- Tampilan Tagihan Menunggu Konfirmasi Bayar Pelanggan -->
                <div class="text-center border-b border-dashed border-slate-200 pb-4 mb-4">
                    <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Tagihan Pesanan</span>
                    <div class="text-3xl font-black text-slate-900 mt-1">
                        Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                    </div>
                    <span class="inline-block mt-2 text-[11px] font-bold text-orange-600 bg-orange-50 px-2.5 py-0.5 rounded-full">
                        Kode Nota: {{ $transaksi->kode_transaksi }}
                    </span>
                </div>

                <!-- Rincian Menu yang Dipesan -->
                <div class="mb-6">
                    <div class="text-[11px] font-bold text-slate-500 uppercase mb-2">Rincian Pesanan</div>
                    <div class="space-y-2 max-h-40 overflow-y-auto bg-slate-50 p-3 rounded-xl border border-slate-200">
                        @foreach($transaksi->detailTransaksi as $item)
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-700 font-medium">{{ $item->kuantitas }}x {{ $item->menu->namaMenu }}</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Form Tombol Bayar Sekarang -->
                <form action="{{ route('qris.pelanggan.proses', $transaksi->kode_transaksi) }}" method="POST">
                    @csrf
                    <button type="submit" class="wf-btn-dark w-full py-3.5 text-sm font-extrabold uppercase tracking-wider rounded-xl shadow-lg">
                        Bayar Sekarang
                    </button>
                </form>
                <p class="text-[10px] text-center text-slate-400 mt-3">
                    Pastikan nominal pembayaran sudah sesuai sebelum menekan tombol bayar.
                </p>
            @endif
        </div>

    </div>
</div>
@endsection