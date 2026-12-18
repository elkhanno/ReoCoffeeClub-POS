@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]" 
     x-data="{ 
         modalPin: false, 
         selectedTrxId: null, 
         selectedKodeTrx: '',
         pinInput: '',
         bukaModalPin(id, kode) {
             this.selectedTrxId = id;
             this.selectedKodeTrx = kode;
             this.pinInput = '';
             this.modalPin = true;
         }
     }" 
     x-cloak>

    <!-- Header Riwayat (Wireframe 12) -->
    <header class="wf-box border-t-0 border-l-0 border-r-0 bg-white px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.pos') }}" class="text-xs font-bold hover:underline">&larr; Kembali ke POS</a>
            <span class="font-bold text-sm">| Riwayat Pesanan (Shift Ini)</span>
        </div>
        <span class="text-xs text-zinc-500 font-medium">Kasir: <strong class="text-black">{{ Auth::user()->nama }}</strong></span>
    </header>

    <main class="flex-1 p-6 flex flex-col items-center">
        <div class="w-full max-w-5xl">
            
            <!-- Notifikasi Pesan Sukses / Error -->
            @if(session('success'))
                <div class="bg-green-100 border-2 border-green-600 text-green-800 text-xs p-3 mb-4 font-semibold">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-2 border-red-600 text-red-800 text-xs p-3 mb-4 font-semibold">
                    ✕ {{ session('error') }}
                </div>
            @endif

            <!-- Info Box Sesuai Perancangan SKPL -->
            <div class="wf-box p-3 bg-zinc-100 mb-6 text-xs text-zinc-700 border-l-4 border-l-[#18181B]">
                <strong>Info:</strong> Mode Read-Only. Pembatalan transaksi membutuhkan otorisasi PIN Admin/Pemilik. Transaksi yang telah lunas dikunci untuk menjaga keakuratan laporan kas.
            </div>

            <!-- Tabel Riwayat Transaksi (Wireframe 12) -->
            <div class="wf-box bg-white overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-zinc-100 border-b-2 border-[#18181B] font-bold text-zinc-800">
                            <th class="p-3 border-r border-zinc-300">Waktu</th>
                            <th class="p-3 border-r border-zinc-300">ID Transaksi</th>
                            <th class="p-3 border-r border-zinc-300">Menu / Item</th>
                            <th class="p-3 border-r border-zinc-300">Metode</th>
                            <th class="p-3 border-r border-zinc-300 text-right">Total (Rp)</th>
                            <th class="p-3 border-r border-zinc-300 text-center">Status</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($transaksis as $trx)
                            <tr class="hover:bg-zinc-50 transition">
                                <td class="p-3 border-r border-zinc-200 font-medium">
                                    {{ \Carbon\Carbon::parse($trx->tanggal)->format('H:i') }} WIB
                                </td>
                                <td class="p-3 border-r border-zinc-200 font-bold text-zinc-900">
                                    {{ $trx->kode_transaksi }}
                                </td>
                                <td class="p-3 border-r border-zinc-200">
                                    @foreach($trx->detailTransaksi as $dtl)
                                        <div>{{ $dtl->kuantitas }}x {{ $dtl->menu->namaMenu }}</div>
                                    @endforeach
                                </td>
                                <td class="p-3 border-r border-zinc-200 font-semibold">
                                    {{ $trx->metode ?? '-' }}
                                </td>
                                <td class="p-3 border-r border-zinc-200 text-right font-bold {{ $trx->status === 'Dibatalkan' ? 'line-through text-zinc-400' : 'text-zinc-900' }}">
                                    {{ number_format($trx->total, 0, ',', '.') }}
                                </td>
                                <td class="p-3 border-r border-zinc-200 text-center">
                                    @if($trx->status === 'Dibayar')
                                        <span class="px-2.5 py-1 bg-green-100 text-green-800 font-extrabold text-[10px] uppercase border border-green-400">
                                            LUNAS
                                        </span>
                                    @elseif($trx->status === 'Menunggu Pembayaran')
                                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-extrabold text-[10px] uppercase border border-amber-400">
                                            MENUNGGU
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-red-100 text-red-800 font-extrabold text-[10px] uppercase border border-red-400">
                                            BATAL
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    {{-- KONDISI 1: Status LUNAS (Cetak Struk Saja) --}}
                                    @if($trx->status === 'Dibayar')
                                        <a href="{{ route('kasir.struk', $trx->transaksiID) }}" class="wf-btn-light px-3 py-1 text-[11px] font-bold inline-block">
                                            Struk
                                        </a>

                                    {{-- KONDISI 2: Status MENUNGGU (Bayar atau Batalkan dengan PIN) --}}
                                    @elseif($trx->status === 'Menunggu Pembayaran')
                                        <div class="flex justify-center gap-1.5">
                                            <a href="{{ route('kasir.pembayaran', $trx->transaksiID) }}" class="wf-btn-dark px-3 py-1 text-[11px] font-bold">
                                                Bayar
                                            </a>
                                            <!-- Tombol Memicu Pop-up PIN Wireframe 10 -->
                                            <button type="button" 
                                                    @click="bukaModalPin({{ $trx->transaksiID }}, '{{ $trx->kode_transaksi }}')" 
                                                    class="wf-btn-light px-2 py-1 text-[11px] font-bold text-red-600 border-red-600 hover:bg-red-50">
                                                Batalkan
                                            </button>
                                        </div>

                                    {{-- KONDISI 3: Status SUDAH BATAL --}}
                                    @else
                                        <span class="text-zinc-400 text-[11px] italic">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-zinc-400 text-xs italic">
                                    Belum ada transaksi pada shift ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- POP-UP MODAL OTORISASI PIN ADMIN (Sesuai Wireframe 10 Figma) -->
    <div x-show="modalPin" 
         class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
         x-transition>
        <div class="wf-box bg-white w-full max-w-sm p-6 text-center shadow-2xl relative"
             @click.away="modalPin = false">
            <div class="text-3xl mb-2">🔒</div>
            <h3 class="font-extrabold text-base mb-1">Otorisasi Pembatalan</h3>
            <p class="text-xs text-zinc-600 mb-4 leading-relaxed">
                Masukkan PIN Admin untuk menyetujui pembatalan pesanan <strong x-text="selectedKodeTrx" class="text-black"></strong>.
            </p>

            <form :action="'/kasir/transaksi/' + selectedTrxId + '/batal-dengan-pin'" method="POST">
                @csrf
                
                <!-- Kotak Input 6 Digit PIN -->
                <div class="mb-5 flex flex-col items-center">
                    <input type="password" 
                           name="pin" 
                           x-model="pinInput"
                           maxlength="6" 
                           placeholder="••••••" 
                           required 
                           autocomplete="off"
                           class="wf-box w-48 p-2.5 text-center text-2xl tracking-[0.4em] font-extrabold focus:outline-none focus:ring-2 focus:ring-black">
                    <div class="text-[10px] text-zinc-400 mt-1.5 italic">PIN Default Demo: 123456</div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="modalPin = false" class="wf-btn-light py-2 text-xs font-bold">
                        KEMBALI
                    </button>
                    <button type="submit" 
                            :disabled="pinInput.length !== 6"
                            class="wf-btn-dark py-2 text-xs font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                        KONFIRMASI
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection