<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BahanBaku;

class BahanBakuController extends Controller
{
    // Wireframe 5: Daftar Stok Bahan Baku
    public function index()
    {
        $bahanBakus = BahanBaku::orderBy('kode_bahan', 'asc')->get();
        return view('admin.stok.index', compact('bahanBakus'));
    }

    // Frame 15 (Mode Tambah Baru): Formulir Tambah Bahan Baku Baru
    public function create()
    {
        // Generate kode bahan otomatis (misal: B08)
        $count = BahanBaku::count() + 1;
        $nextKode = 'B' . str_pad($count, 2, '0', STR_PAD_LEFT);

        return view('admin.stok.form', [
            'isEdit' => false,
            'bahan' => new BahanBaku(['kode_bahan' => $nextKode, 'stok' => 0]),
        ]);
    }

    // Simpan Bahan Baku Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_Bahan' => 'required|string|max:100',
            'satuan' => 'required|string|max:20',
            'stok' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        BahanBaku::create([
            'kode_bahan' => $request->kode_bahan,
            'nama_Bahan' => $request->nama_Bahan,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'status_tersedia' => $request->stok > 0 ? 1 : 0,
            'keterangan_terakhir' => $request->keterangan ?? 'Stok awal ditambahkan',
        ]);

        return redirect()->route('admin.stok.index')->with('success_modal', true);
    }

    // Frame 15 (Mode Edit/Penyesuaian): Formulir Edit / Penyesuaian Stok
    public function edit($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        return view('admin.stok.form', [
            'isEdit' => true,
            'bahan' => $bahan,
        ]);
    }

    // Simpan Penyesuaian Stok (Tambah / Kurang)
    public function update(Request $request, $id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $request->validate([
            'jenis_penyesuaian' => 'required|in:tambah,kurang',
            'jumlah_penyesuaian' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $bahan) {
            $jumlah = $request->jumlah_penyesuaian;

            if ($request->jenis_penyesuaian === 'tambah') {
                $bahan->stok += $jumlah;
            } else {
                // Cegah stok bernilai negatif
                if ($bahan->stok < $jumlah) {
                    return back()->withErrors(['jumlah_penyesuaian' => 'Stok tidak mencukupi untuk dikurangi sebanyak itu!'])->withInput();
                }
                $bahan->stok -= $jumlah;
            }

            // Perbarui status ketersediaan
            $bahan->status_tersedia = $bahan->stok > 0 ? 1 : 0;
            $bahan->keterangan_terakhir = $request->keterangan ?? ($request->jenis_penyesuaian === 'tambah' ? 'Penambahan stok manual' : 'Pengurangan stok manual');
            $bahan->save();

            // Memicu Pop-up Frame 20 Berhasil di halaman index
            return redirect()->route('admin.stok.index')->with('success_modal', true);
        });
    }
}