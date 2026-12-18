@extends('layouts.app')

@section('title', 'Pembayaran QRIS - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8FAFC]" 
     x-data="qrisMonitor({{ $transaksi->transaksiID }}, '{{ route('kasir.qris.status', $transaksi->transaksiID) }}', '{{ $paymentUrl }}')" 
     x-init="initQrAndPolling()"
     x-cloak>

    <!-- Header Seragam: Tombol Kembali Putih di Kiri + Tanpa [Kasir] -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.pembayaran', $transaksi->transaksiID) }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Pembayaran QRIS Dinamis</span>
        </div>
        <span class="text-xs text-slate-500 font-medium">
            Kasir: <strong class="text-slate-900">{{ $transaksi->user->nama }}</strong>
        </span>
    </header>

    <main class="flex-1 p-6 flex flex-col items-center justify-center">
        <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- PANEL KIRI: Ringkasan Pesanan -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm">
                <div>
                    <div class="flex justify-between items-center border-b border-slate-200 pb-3 mb-4">
                        <h3 class="font-extrabold text-sm text-slate-900">Ringkasan Pesanan</h3>
                        <span class="text-xs font-extrabold text-orange-600 bg-orange-50 px-2.5 py-0.5 rounded-full border border-orange-200">
                            {{ $transaksi->kode_transaksi }}
                        </span>
                    </div>

                    <div class="flex justify-between text-xs mb-1.5">
                        <span class="text-slate-500">Waktu Transaksi</span>
                        <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between text-xs mb-4">
                        <span class="text-slate-500">Kasir Shift</span>
                        <span class="font-semibold text-slate-800">{{ $transaksi->user->nama }}</span>
                    </div>

                    <div class="border-t border-b border-slate-200 py-3 my-2 space-y-2.5 max-h-56 overflow-y-auto">
                        @foreach($transaksi->detailTransaksi as $item)
                            <div class="flex justify-between text-xs">
                                <span class="text-slate-700 font-medium">{{ $item->kuantitas }}x {{ $item->menu->namaMenu }}</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center font-black text-lg text-slate-900 pt-2 mb-3">
                        <span>TOTAL BAYAR</span>
                        <span class="text-orange-600">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-lg text-[11px] text-slate-600 border border-slate-200">
                        <strong class="text-slate-900">QRIS Dinamis Otomatis:</strong>
                        <p class="mt-0.5 leading-relaxed">
                            Nominal tagihan sudah terkunci pada kode QR. Halaman akan otomatis mencetak struk begitu pembayaran diterima.
                        </p>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: QR Code Dinamis & Auto-Detect Status -->
            <div class="wf-box p-6 flex flex-col justify-between shadow-sm items-center text-center">
                <div class="w-full">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-3">
                        <h3 class="font-extrabold text-sm text-slate-900">Scan QRIS untuk Membayar</h3>
                        <span class="text-[10px] font-black tracking-wider uppercase px-2 py-0.5 rounded bg-slate-900 text-white">QRIS</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-4 text-left">
                        Arahkan kamera HP pelanggan ke kode QR di bawah ini untuk menyelesaikan pembayaran.
                    </p>

                    <!-- Kotak QR Code Dinamis Asli -->
                    <div class="w-56 h-56 mx-auto p-3.5 bg-white border-2 border-slate-200 rounded-2xl shadow-sm flex items-center justify-center mb-3 relative">
                        <div id="qrcode-container" class="flex items-center justify-center"></div>
                    </div>

                    <!-- Link Pengujian Cepat di Laptop (Jika Demo Tanpa HP) -->
                    <div class="mb-4">
                        <a href="{{ $paymentUrl }}" target="_blank" class="text-[11px] font-semibold text-orange-600 hover:underline">
                            Buka simulasi layar HP di tab baru &nearr;
                        </a>
                    </div>

                    <!-- Indikator Status Real-Time -->
                    <template x-if="!isPaid">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 border border-amber-300 text-amber-800 text-xs font-bold mb-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                            <span>Menunggu Pelanggan Scan & Bayar...</span>
                        </div>
                    </template>

                    <template x-if="isPaid">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-bold mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>Pembayaran Diterima! Membuka Struk...</span>
                        </div>
                    </template>
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="w-full pt-4 border-t border-slate-200">
                    <a href="{{ route('kasir.pembayaran', $transaksi->transaksiID) }}" class="wf-btn-light w-full py-2.5 text-center text-xs font-bold block hover:border-orange-500">
                        GANTI METODE PEMBAYARAN
                    </a>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<!-- Library QRCode.js untuk Generate QR Dinamis Asli -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    function qrisMonitor(transaksiId, statusUrl, paymentUrl) {
        return {
            isPaid: false,
            timer: null,

            initQrAndPolling() {
                // 1. Render gambar QR Code dinamis sesuai URL transaksi
                const container = document.getElementById('qrcode-container');
                container.innerHTML = '';
                new QRCode(container, {
                    text: paymentUrl,
                    width: 185,
                    height: 185,
                    colorDark: "#0F172A",
                    colorLight: "#FFFFFF",
                    correctLevel: QRCode.CorrectLevel.M
                });

                // 2. Jalankan polling otomatis setiap 1.5 detik mengecek apakah HP sudah membayar
                this.timer = setInterval(() => {
                    this.checkPaymentStatus();
                }, 1500);
            },

            async checkPaymentStatus() {
                if (this.isPaid) return;

                try {
                    const response = await fetch(statusUrl, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();

                    if (data.status === 'Dibayar' && data.redirect_url) {
                        this.isPaid = true;
                        clearInterval(this.timer);

                        // Otomatis pindah ke halaman struk setelah 600ms
                        setTimeout(() => {
                            window.location.href = data.redirect_url;
                        }, 600);
                    }
                } catch (e) {
                    console.error('Gagal mengecek status QRIS:', e);
                }
            }
        }
    }
</script>
@endpush