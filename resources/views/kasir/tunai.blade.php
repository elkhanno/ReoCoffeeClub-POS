@extends('layouts.app')

@section('title', 'Pembayaran Tunai - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]"
     x-data="tunaiApp({{ $transaksi->total }})"
     x-cloak>

    <!-- Header (Sesuai Frame 14) -->
    <header class="wf-box border-t-0 border-l-0 border-r-0 bg-white px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.pembayaran', $transaksi->transaksiID) }}" class="text-xs font-bold hover:underline">&larr; Kembali</a>
            <span class="font-bold text-sm">| [Kasir] Pembayaran Tunai</span>
        </div>
    </header>

    <main class="flex-1 p-6 flex flex-col items-center justify-center">
        <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- PANEL KIRI: Ringkasan Pesanan (Persis Frame 14) -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <h3 class="font-bold text-sm border-b-2 border-[#18181B] pb-2 mb-4">Ringkasan Pesanan</h3>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-zinc-500">No. Transaksi</span>
                        <span class="font-bold">{{ $transaksi->kode_transaksi }}</span>
                    </div>
                    <div class="flex justify-between text-xs mb-4">
                        <span class="text-zinc-500">Kasir</span>
                        <span class="font-medium">{{ $transaksi->user->nama }}</span>
                    </div>

                    <div class="border-t border-b border-zinc-200 py-3 my-2 space-y-2">
                        @foreach($transaksi->detailTransaksi as $item)
                            <div class="flex justify-between text-xs">
                                <span>{{ $item->kuantitas }}x {{ $item->menu->namaMenu }}</span>
                                <span class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center font-extrabold text-base pt-2 mb-3">
                        <span>TOTAL BAYAR</span>
                        <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-zinc-100 p-2.5 text-[11px] text-zinc-700 border border-zinc-300">
                        <strong>Metode pembayaran:</strong> TUNAI (Cash)
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: Input Nominal Cash & Kalkulasi Kembalian -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <h3 class="font-bold text-sm border-b-2 border-[#18181B] pb-2 mb-4">Input Uang Diterima</h3>
                    
                    <form id="formTunai" action="{{ route('kasir.tunai.proses', $transaksi->transaksiID) }}" method="POST">
                        @csrf
                        
                        <!-- Input Nominal Uang Cash -->
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-zinc-600 mb-1">Nominal Cash Pelanggan (Rp)</label>
                            <input type="number" 
                                   name="uang_diterima" 
                                   x-model.number="uangDiterima"
                                   placeholder="Contoh: 50000" 
                                   required
                                   class="wf-box w-full p-3 text-lg font-extrabold tracking-wide text-center focus:outline-none focus:ring-2 focus:ring-black">
                        </div>

                        <!-- Tombol Cepat (Quick Cash Buttons) -->
                        <div class="grid grid-cols-3 gap-2 mb-6">
                            <button type="button" @click="uangDiterima = totalTagihan" class="wf-btn-light py-2 text-xs font-bold">Uang Pas</button>
                            <button type="button" @click="uangDiterima = 50000" class="wf-btn-light py-2 text-xs font-bold">50.000</button>
                            <button type="button" @click="uangDiterima = 100000" class="wf-btn-light py-2 text-xs font-bold">100.000</button>
                        </div>

                        <!-- Kotak Informasi Kembalian Otomatis -->
                        <div class="wf-box p-4 bg-zinc-50 mb-6 text-center">
                            <template x-if="uangDiterima === null || uangDiterima === '' || uangDiterima === 0">
                                <div class="text-xs text-zinc-400 font-medium">Masukkan uang pelanggan di atas</div>
                            </template>

                            <template x-if="uangDiterima > 0 && uangDiterima < totalTagihan">
                                <div class="text-red-600 font-bold text-xs">
                                    ⚠️ Uang Kurang: <span x-text="formatRupiah(totalTagihan - uangDiterima)"></span>
                                </div>
                            </template>

                            <template x-if="uangDiterima === totalTagihan">
                                <div class="text-green-700 font-extrabold text-sm">
                                    ✓ Uang Pas (Tidak Ada Kembalian)
                                </div>
                            </template>

                            <template x-if="uangDiterima > totalTagihan">
                                <div>
                                    <div class="text-xs text-zinc-500 font-medium">Kembalian:</div>
                                    <div class="text-xl font-extrabold text-black" x-text="formatRupiah(uangDiterima - totalTagihan)"></div>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>

                <!-- Tombol Navigasi Bawah (Persis Frame 14) -->
                <div class="flex gap-3">
                    <a href="{{ route('kasir.pembayaran', $transaksi->transaksiID) }}" class="wf-btn-light w-1/2 py-2.5 text-center text-xs font-bold">
                        GANTI METODE
                    </a>

                    <button type="submit" 
                            form="formTunai"
                            :disabled="uangDiterima < totalTagihan"
                            class="wf-btn-dark w-1/2 py-2.5 text-xs font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                        LANJUT CETAK STRUK
                    </button>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    function tunaiApp(total) {
        return {
            totalTagihan: total,
            uangDiterima: null,

            formatRupiah(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
            }
        }
    }
</script>
@endpush