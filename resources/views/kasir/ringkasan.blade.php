@extends('layouts.app')

@section('title', 'Ringkasan Pembayaran - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]" 
     x-data="{ 
         metode: 'Tunai', 
         modalBatal: false 
     }" 
     x-cloak>

    <!-- Header -->
    <header class="wf-box border-t-0 border-l-0 border-r-0 bg-white px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.pos') }}" class="text-xs font-bold hover:underline">&larr; Kembali</a>
            <span class="font-bold text-sm">| [Kasir] Ringkasan Pembayaran / Pilih Metode</span>
        </div>
    </header>

    <main class="flex-1 p-6 flex flex-col items-center justify-center">
        <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- PANEL KIRI: Rincian Pesanan (Frame 13) -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <h3 class="font-bold text-sm border-b-2 border-[#18181B] pb-2 mb-4">Pesanan</h3>
                    <table class="w-full text-xs text-left mb-6">
                        <thead>
                            <tr class="border-b border-zinc-200 text-zinc-500">
                                <th class="py-1">Item</th>
                                <th class="py-1 text-center">Qty</th>
                                <th class="py-1 text-right">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksi as $item)
                                <tr class="border-b border-zinc-100">
                                    <td class="py-2 font-medium">{{ $item->menu->namaMenu }}</td>
                                    <td class="py-2 text-center">{{ $item->kuantitas }}</td>
                                    <td class="py-2 text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t-2 border-[#18181B] pt-4">
                    <div class="flex justify-between items-center font-extrabold text-base mb-4">
                        <span>TOTAL</span>
                        <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-zinc-100 p-3 text-[11px] text-zinc-600 border border-zinc-300">
                        <div><strong>ID Transaksi:</strong> {{ $transaksi->kode_transaksi }}</div>
                        <div><strong>Status:</strong> <span class="font-bold text-amber-600">{{ $transaksi->status }}</span></div>
                        <div><strong>Kasir:</strong> {{ $transaksi->user->nama }}</div>
                        <div class="mt-2 text-[10px] text-zinc-500 italic">
                            Transaksi sudah dicatat sebelum pembayaran, agar pesanan batal tetap muncul dalam rekap.
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: Pilih Metode Pembayaran (Frame 13) -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <h3 class="font-bold text-sm border-b-2 border-[#18181B] pb-2 mb-4">Pilih Metode Pembayaran</h3>
                    <div class="grid grid-cols-2 gap-4 my-6">
                        <!-- Kartu Tunai -->
                        <div @click="metode = 'Tunai'"
                             :class="metode === 'Tunai' ? 'ring-2 ring-[#18181B] bg-zinc-100' : 'hover:bg-zinc-50'"
                             class="wf-box p-6 flex flex-col items-center justify-center cursor-pointer text-center transition">
                            <span class="text-xl font-bold mb-2">Rp</span>
                            <span class="font-extrabold text-xs">TUNAI</span>
                        </div>

                        <!-- Kartu QRIS -->
                        <div @click="metode = 'QRIS'"
                             :class="metode === 'QRIS' ? 'ring-2 ring-[#18181B] bg-zinc-100' : 'hover:bg-zinc-50'"
                             class="wf-box p-6 flex flex-col items-center justify-center cursor-pointer text-center transition">
                            <span class="text-xl font-bold mb-2">⛶</span>
                            <span class="font-extrabold text-xs">QRIS</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="flex gap-2">
                    <a href="{{ route('kasir.pos') }}" class="wf-btn-light w-1/3 py-2 text-center text-xs font-bold">KEMBALI</a>
                    
                    <!-- Tombol Buka Pop-up Konfirmasi Batal (Frame 22) -->
                    <button type="button" @click="modalBatal = true" class="wf-btn-light w-1/3 py-2 text-xs font-bold text-red-600 border-red-600">
                        BATALKAN
                    </button>
                    
                    <!-- Tombol Lanjutkan Dinamis Sesuai Pilihan (Tunai atau QRIS) -->
                    <a :href="metode === 'Tunai' ? '{{ route('kasir.tunai', $transaksi->transaksiID) }}' : '{{ route('kasir.qris', $transaksi->transaksiID) }}'"
                       class="wf-btn-dark w-1/3 py-2 text-center text-xs font-bold block">
                        LANJUTKAN
                    </a>
                </div>
            </div>

        </div>
    </main>

    <!-- POP-UP MODAL BATALKAN TRANSAKSI (Sesuai Frame 22 Figma) -->
    <div x-show="modalBatal" 
         class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
         x-transition>
        <div class="wf-box bg-white w-full max-w-sm p-6 text-center shadow-2xl relative"
             @click.away="modalBatal = false">
            <div class="w-12 h-12 wf-box rounded-full mx-auto flex items-center justify-center font-extrabold text-xl mb-3">!</div>
            <h3 class="font-extrabold text-base mb-2">Batalkan Transaksi?</h3>
            <p class="text-xs text-zinc-600 mb-6 leading-relaxed">
                Transaksi <strong class="text-black">{{ $transaksi->kode_transaksi }}</strong> akan berstatus <strong>DIBATALKAN</strong>. Data tetap tercatat pada riwayat dan laporan.
            </p>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" @click="modalBatal = false" class="wf-btn-light py-2 text-xs font-bold">KEMBALI</button>
                <form action="{{ route('kasir.batal', $transaksi->transaksiID) }}" method="POST">
                    @csrf
                    <button type="submit" class="wf-btn-dark w-full py-2 text-xs font-bold">YA, BATALKAN</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection