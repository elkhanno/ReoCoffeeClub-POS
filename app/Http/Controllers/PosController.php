<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class PosController extends Controller
{
    // Wireframe 9: Layar Utama POS Kasir
    public function index()
    {
        $kategoriList = ['Semua', 'Signature', 'Basic', 'Base Brew', 'Non-Coffee', 'Pastry'];

        // Ambil semua menu aktif beserta data resep & stok bahan bakunya
        $menus = Menu::with(['resep.bahanBaku'])
            ->where('status_aktif', 1)
            ->get()
            ->map(function ($menu) {
                // Jalankan fungsi evaluasi ketersediaan stok bahan baku
                $menu->is_available = $menu->cekKetersediaanStok();
                return $menu;
            });

        return view('kasir.pos', compact('menus', 'kategoriList'));
    }

    // Memproses Keranjang -> Simpan Transaksi dengan status 'Menunggu Pembayaran'
    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menuID' => 'required|exists:menu,menuID',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $total = 0;
            $itemsToSave = [];

            // 1. Validasi ulang stok seluruh item & akumulasi kebutuhan bahan di keranjang
            $akumulasiBahan = [];
            foreach ($request->items as $item) {
                $qty = (int) $item['qty'];
                $menu = Menu::with('resep.bahanBaku')->lockForUpdate()->findOrFail($item['menuID']);

                if (!$menu->cekKetersediaanStok($qty)) {
                    return back()->with('error', "Menu '{$menu->namaMenu}' tidak dapat dipesan karena stok bahan tidak mencukupi untuk {$qty} porsi!");
                }

                foreach ($menu->resep as $r) {
                    $bahanID = $r->bahanID;
                    $akumulasiBahan[$bahanID] = ($akumulasiBahan[$bahanID] ?? 0) + ($r->jumlah * $qty);

                    if (!$r->bahanBaku || $r->bahanBaku->stok < $akumulasiBahan[$bahanID]) {
                        return back()->with('error', "Total kebutuhan bahan '{$r->bahanBaku->nama_Bahan}' melebihi stok gudang!");
                    }
                }

                $subtotal = $menu->harga * $qty;
                $total += $subtotal;

                $itemsToSave[] = [
                    'menuID' => $menu->menuID,
                    'kuantitas' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            // 2. Generate Nomor Transaksi Unik Secara Global (Anti-Duplikat Lintas Hari)
            $lastId = Transaksi::lockForUpdate()->max('transaksiID') ?? 0;
            $nextNumber = $lastId + 1;
            $kodeTransaksi = 'TRX-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Pengaman tambahan jika kode transaksi kebetulan sudah ada di database
            while (Transaksi::where('kode_transaksi', $kodeTransaksi)->exists()) {
                $nextNumber++;
                $kodeTransaksi = 'TRX-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }

            // 3. Simpan transaksi (Status: Menunggu Pembayaran, stok BELUM dipotong)
            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'userID' => Auth::id(),
                'tanggal' => now(),
                'total' => $total,
                'status' => 'Menunggu Pembayaran',
            ]);

            // 4. Simpan detail rincian menu yang dipesan
            foreach ($itemsToSave as $detail) {
                $detail['transaksiID'] = $transaksi->transaksiID;
                DetailTransaksi::create($detail);
            }

            // Arahkan ke Layar Ringkasan Pembayaran (Frame 13)
            return redirect()->route('kasir.pembayaran', ['id' => $transaksi->transaksiID]);
        });
    }

    // Frame 13: Ringkasan Pembayaran & Pilih Metode
    public function ringkasanPembayaran($id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu', 'user'])->findOrFail($id);

        if ($transaksi->status !== 'Menunggu Pembayaran') {
            return redirect()->route('kasir.pos');
        }

        return view('kasir.ringkasan', compact('transaksi'));
    }

    // Halaman Pembayaran Tunai (Layout ala Frame 14)
    public function pembayaranTunai($id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu', 'user'])->findOrFail($id);

        if ($transaksi->status !== 'Menunggu Pembayaran') {
            return redirect()->route('kasir.pos');
        }

        return view('kasir.tunai', compact('transaksi'));
    }

    // Eksekusi Pembayaran Tunai + Pemotongan Stok Bahan Baku Otomatis
    public function prosesBayarTunai(Request $request, $id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu.resep.bahanBaku'])->findOrFail($id);

        if ($transaksi->status !== 'Menunggu Pembayaran') {
            return redirect()->route('kasir.pos')->with('error', 'Transaksi sudah diproses sebelumnya.');
        }

        $request->validate([
            'uang_diterima' => 'required|numeric|min:' . $transaksi->total,
        ], [
            'uang_diterima.min' => 'Nominal uang yang diterima kurang dari total pembayaran!',
        ]);

        return DB::transaction(function () use ($request, $transaksi) {
            $uangDiterima = $request->uang_diterima;
            $kembalian = $uangDiterima - $transaksi->total;

            // 1. Pemotongan Stok Bahan Baku Otomatis (Dengan Database Row Locking)
            foreach ($transaksi->detailTransaksi as $detail) {
                $menu = $detail->menu;
                foreach ($menu->resep as $resepItem) {
                    $bahan = \App\Models\BahanBaku::lockForUpdate()->find($resepItem->bahanID);
                    
                    if (!$bahan || $bahan->stok < ($resepItem->jumlah * $detail->kuantitas)) {
                        throw new \Exception("Stok bahan '{$bahan->nama_Bahan}' mendadak tidak mencukupi di gudang.");
                    }

                    // Potong stok bahan baku
                    $bahan->decrement('stok', $resepItem->jumlah * $detail->kuantitas);

                    // Update status_tersedia jika stok sudah 0
                    if ($bahan->stok <= 0) {
                        $bahan->update(['status_tersedia' => 0]);
                    }
                }
            }

            // 2. Perbarui Status Transaksi menjadi 'Dibayar'
            $transaksi->update([
                'metode' => 'Tunai',
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'status' => 'Dibayar',
            ]);

            return redirect()->route('kasir.struk', ['id' => $transaksi->transaksiID]);
        });
    }

    // Wireframe 11: Halaman Preview Cetak Struk
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu', 'user'])->findOrFail($id);

        if ($transaksi->status !== 'Dibayar') {
            return redirect()->route('kasir.pos');
        }

        return view('kasir.struk', compact('transaksi'));
    }

    // Pembatalan Transaksi yang Berstatus 'Menunggu Pembayaran'
    public function batalkanTransaksi($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Hanya transaksi yang BELUM dibayar yang dapat dibatalkan
        if ($transaksi->status === 'Menunggu Pembayaran') {
            $transaksi->update(['status' => 'Dibatalkan']);
            
            // Mengarahkan kembali ke halaman sebelumnya (baik dari Ringkasan maupun dari Riwayat)
            return redirect()->back()->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil dibatalkan.");
        }

        return redirect()->back()->with('error', 'Transaksi sudah diproses dan tidak dapat dibatalkan!');
    }

    // Frame 14: Tampilan Layar Pembayaran QRIS Dinamis (Laptop Kasir)
    public function pembayaranQris($id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu', 'user'])->findOrFail($id);

        if ($transaksi->status !== 'Menunggu Pembayaran') {
            return redirect()->route('kasir.struk', ['id' => $transaksi->transaksiID]);
        }

        // Deteksi IP Wi-Fi Asli Laptop via Routing Table OS (Menghindari IP VirtualBox/VMware)
        $host = request()->getHost();
        $port = request()->getPort();

        if (in_array($host, ['127.0.0.1', 'localhost'])) {
            $detectedIp = null;

            // Cara 1: Cek rute keluar aktif ke jaringan Wi-Fi/Router
            $sock = @stream_socket_client('udp://8.8.8.8:53', $errno, $errstr, 1);
            if ($sock) {
                $localName = stream_socket_get_name($sock, false);
                fclose($sock);
                if ($localName && str_contains($localName, ':')) {
                    $candidate = explode(':', $localName)[0];
                    if (!str_starts_with($candidate, '127.')) {
                        $detectedIp = $candidate;
                    }
                }
            }

            // Cara 2 (Cadangan): Filter daftar IP laptop & lewati IP gateway virtual (*.1)
            if (!$detectedIp) {
                $ips = gethostbynamel(gethostname()) ?: [];
                foreach ($ips as $ip) {
                    if (!str_starts_with($ip, '127.') && !str_ends_with($ip, '.1')) {
                        $detectedIp = $ip;
                        break;
                    }
                }
            }

            if ($detectedIp) {
                $host = $detectedIp;
            }
        }

        $portSuffix = ($port && !in_array($port, [80, 443])) ? ':' . $port : '';
        $paymentUrl = request()->getScheme() . '://' . $host . $portSuffix . '/qris-pay/' . $transaksi->kode_transaksi;

        return view('kasir.qris', compact('transaksi', 'paymentUrl'));
    }

    // Endpoint JSON untuk Auto-Detect Pembayaran di Layar Kasir (Polling tiap 1.5 detik)
    public function cekStatusQris($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        return response()->json([
            'status' => $transaksi->status,
            'redirect_url' => $transaksi->status === 'Dibayar' 
                ? route('kasir.struk', ['id' => $transaksi->transaksiID]) 
                : null,
        ]);
    }

    // Halaman Simulasi Pembayaran QRIS yang Terbuka di HP Pelanggan Setelah Scan
    public function halamanBayarPelanggan($kode)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu'])->where('kode_transaksi', $kode)->firstOrFail();

        return view('kasir.qris_pelanggan', compact('transaksi'));
    }

    // Eksekusi Pembayaran dari HP Pelanggan -> Otomatis Lunas & Potong Stok Gudang
    public function prosesBayarPelanggan($kode)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu.resep.bahanBaku'])
            ->where('kode_transaksi', $kode)
            ->firstOrFail();

        // Jika sudah dibayar sebelumnya, langsung tampilkan halaman sukses
        if ($transaksi->status === 'Dibayar') {
            return redirect()->route('qris.pelanggan', ['kode' => $transaksi->kode_transaksi]);
        }

        if ($transaksi->status === 'Dibatalkan') {
            return back()->with('error', 'Maaf, transaksi ini sudah dibatalkan oleh kasir.');
        }

        return DB::transaction(function () use ($transaksi) {
            $lockedTransaksi = Transaksi::with(['detailTransaksi.menu.resep.bahanBaku'])
                ->where('transaksiID', $transaksi->transaksiID)
                ->lockForUpdate()
                ->first();

            if ($lockedTransaksi->status === 'Menunggu Pembayaran') {
                // 1. Potong Stok Bahan Baku Otomatis
                foreach ($lockedTransaksi->detailTransaksi as $detail) {
                    $menu = $detail->menu;
                    foreach ($menu->resep as $resepItem) {
                        $bahan = \App\Models\BahanBaku::lockForUpdate()->find($resepItem->bahanID);

                        if (!$bahan || $bahan->stok < ($resepItem->jumlah * $detail->kuantitas)) {
                            throw new \Exception("Stok bahan '{$bahan->nama_Bahan}' tidak mencukupi di gudang.");
                        }

                        $bahan->decrement('stok', $resepItem->jumlah * $detail->kuantitas);

                        if ($bahan->stok <= 0) {
                            $bahan->update(['status_tersedia' => 0]);
                        }
                    }
                }

                // 2. Ubah Status Transaksi menjadi 'Dibayar'
                $lockedTransaksi->update([
                    'metode' => 'QRIS',
                    'uang_diterima' => $lockedTransaksi->total,
                    'kembalian' => 0,
                    'status' => 'Dibayar',
                ]);
            }

            return redirect()->route('qris.pelanggan', ['kode' => $lockedTransaksi->kode_transaksi]);
        });
    }

    // Konfirmasi Pembayaran QRIS Berhasil + Potong Stok Bahan Baku Otomatis
    public function konfirmasiBayarQris($id)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu.resep.bahanBaku'])->findOrFail($id);

        if ($transaksi->status !== 'Menunggu Pembayaran') {
            return redirect()->route('kasir.pos')->with('error', 'Transaksi sudah diproses sebelumnya.');
        }

        return DB::transaction(function () use ($transaksi) {
            // 1. Pemotongan Stok Bahan Baku Otomatis via Database Row Locking
            foreach ($transaksi->detailTransaksi as $detail) {
                $menu = $detail->menu;
                foreach ($menu->resep as $resepItem) {
                    $bahan = \App\Models\BahanBaku::lockForUpdate()->find($resepItem->bahanID);
                    
                    if (!$bahan || $bahan->stok < ($resepItem->jumlah * $detail->kuantitas)) {
                        throw new \Exception("Stok bahan '{$bahan->nama_Bahan}' mendadak tidak mencukupi di gudang.");
                    }

                    $bahan->decrement('stok', $resepItem->jumlah * $detail->kuantitas);

                    if ($bahan->stok <= 0) {
                        $bahan->update(['status_tersedia' => 0]);
                    }
                }
            }

            // 2. Perbarui Status Transaksi menjadi 'Dibayar'
            $transaksi->update([
                'metode' => 'QRIS',
                'uang_diterima' => $transaksi->total,
                'kembalian' => 0,
                'status' => 'Dibayar',
            ]);

            return redirect()->route('kasir.struk', ['id' => $transaksi->transaksiID]);
        });
    }

    // Wireframe 12: Halaman Riwayat Pesanan Kasir (Shift Saat Ini)
    public function riwayatPesanan()
    {
        $transaksis = Transaksi::with(['detailTransaksi.menu', 'user'])
            ->where('userID', Auth::id())
            ->whereDate('tanggal', today())
            ->orderBy('transaksiID', 'desc')
            ->get();

        return view('kasir.riwayat', compact('transaksis'));
    }

    // Wireframe 10: Otorisasi PIN Admin untuk Membatalkan Transaksi Kasir
    public function batalkanDenganPin(Request $request, $id)
    {
        $request->validate([
            'pin' => 'required|string|size:6',
        ], [
            'pin.required' => 'PIN Admin wajib dimasukkan!',
            'pin.size' => 'PIN Admin harus berjumlah 6 digit angka.',
        ]);

        // 1. Ambil data akun Admin pemilik kafe yang aktif
        $admin = \App\Models\User::where('role', 'admin')->where('status_akun', 'Aktif')->first();

        // 2. Verifikasi PIN Admin menggunakan Hash::check
        if (!$admin || !\Illuminate\Support\Facades\Hash::check($request->pin, $admin->pin_otorisasi)) {
            return redirect()->back()->with('error', 'PIN Otorisasi Admin Salah! Pembatalan pesanan ditolak sistem.');
        }

        // 3. Cari transaksi yang berstatus Menunggu Pembayaran
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status === 'Menunggu Pembayaran') {
            $transaksi->update(['status' => 'Dibatalkan']);
            return redirect()->back()->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil dibatalkan dengan otorisasi Admin.");
        }

        return redirect()->back()->with('error', 'Transaksi tidak dapat dibatalkan karena sudah diproses!');
    }
}