<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;

class LaporanController extends Controller
{
    // Frame 17: Layar Laporan Transaksi & Filter
    public function index(Request $request)
    {
        // 1. Ambil daftar staf kasir untuk pilihan filter dropdown
        $kasirList = User::where('role', 'kasir')->get();

        // 2. Query transaksi dengan eager loading
        $query = Transaksi::with(['user', 'detailTransaksi.menu']);

        // Filter Rentang Tanggal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Filter Berdasarkan Kasir
        if ($request->filled('kasir_id') && $request->kasir_id !== 'semua') {
            $query->where('userID', $request->kasir_id);
        }

        // Filter Berdasarkan Status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Filter Berdasarkan Metode Pembayaran
        if ($request->filled('metode') && $request->metode !== 'semua') {
            $query->where('metode', $request->metode);
        }

        // Urutkan transaksi dari yang paling baru
        $transaksis = $query->orderBy('tanggal', 'desc')->get();

        // 3. Kalkulasi Ringkasan Finansial (Sesuai Aturan Frame 17)
        // Transaksi batal TIDAK dihitung sebagai pendapatan
        $totalPendapatan = $transaksis->where('status', 'Dibayar')->sum('total');
        $totalTransaksi = $transaksis->count();
        $totalLunas = $transaksis->where('status', 'Dibayar')->count();
        $totalBatal = $transaksis->where('status', 'Dibatalkan')->count();

        return view('admin.laporan.index', compact(
            'transaksis',
            'kasirList',
            'totalPendapatan',
            'totalTransaksi',
            'totalLunas',
            'totalBatal'
        ));
    }

    // Fitur Ekspor Laporan ke Format Microsoft Excel (.csv)
    public function exportExcel(Request $request)
    {
        // 1. Ambil data transaksi persis mengikuti filter yang sedang aktif
        $query = Transaksi::with(['user', 'detailTransaksi.menu']);

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }
        if ($request->filled('kasir_id') && $request->kasir_id !== 'semua') {
            $query->where('userID', $request->kasir_id);
        }
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }
        if ($request->filled('metode') && $request->metode !== 'semua') {
            $query->where('metode', $request->metode);
        }

        $transaksis = $query->orderBy('tanggal', 'asc')->get();

        // 2. Buat nama file unduhan
        $fileName = 'Laporan_Penjualan_ReoCoffee_' . date('Ymd_His') . '.csv';

        // 3. Header HTTP untuk memicu unduhan file Excel di browser
        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"{$fileName}\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // 4. Stream pembuatan isi file spreadsheet
        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');

            // Sisipkan BOM UTF-8 agar Excel mengenali format karakter dengan benar
            fputs($file, "\xEF\xBB\xBF");

            // Baris Judul & Metadata Laporan
            fputcsv($file, ['REO CLUB COFFEE - LAPORAN TRANSAKSI PENJUALAN']);
            fputcsv($file, ['Tanggal Ekspor:', date('d/m/Y H:i') . ' WIB']);
            fputcsv($file, []); // Baris spasi kosong

            // Header Tabel
            fputcsv($file, ['No', 'Tanggal / Waktu', 'ID Transaksi', 'Nama Kasir', 'Metode Bayar', 'Status', 'Total Transaksi (Rp)']);

            $no = 1;
            $totalOmzetLunas = 0;
            $jumlahLunas = 0;
            $jumlahBatal = 0;

            foreach ($transaksis as $trx) {
                if ($trx->status === 'Dibayar') {
                    $totalOmzetLunas += $trx->total;
                    $jumlahLunas++;
                    $statusLabel = 'LUNAS';
                } elseif ($trx->status === 'Dibatalkan') {
                    $jumlahBatal++;
                    $statusLabel = 'BATAL';
                } else {
                    $statusLabel = 'MENUNGGU';
                }

                fputcsv($file, [
                    $no++,
                    \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i'),
                    $trx->kode_transaksi,
                    $trx->user->nama ?? '-',
                    $trx->metode ?? '-',
                    $statusLabel,
                    $trx->total,
                ]);
            }

            // Ringkasan Finansial di Baris Bawah Excel
            fputcsv($file, []);
            fputcsv($file, ['', '', '', '', '', 'TOTAL TRANSAKSI:', count($transaksis)]);
            fputcsv($file, ['', '', '', '', '', 'TRANSAKSI LUNAS:', $jumlahLunas]);
            fputcsv($file, ['', '', '', '', '', 'TRANSAKSI BATAL:', $jumlahBatal]);
            fputcsv($file, ['', '', '', '', '', 'TOTAL PENDAPATAN (LUNAS):', $totalOmzetLunas]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}