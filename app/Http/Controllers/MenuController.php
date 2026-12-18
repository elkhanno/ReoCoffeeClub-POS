<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\Resep;

class MenuController extends Controller
{
    // Wireframe 6: Daftar Katalog Menu Kafe
    public function index()
    {
        $menus = Menu::with(['resep.bahanBaku'])->orderBy('menuID', 'asc')->get()->map(function ($menu) {
            // Evaluasi ketersediaan stok bahan secara dinamis
            $menu->is_available = $menu->cekKetersediaanStok();
            return $menu;
        });

        return view('admin.menu.index', compact('menus'));
    }

    // Frame 19: Formulir Tambah Menu Baru
    public function create()
    {
        $kategoriList = ['Signature', 'Basic', 'Base Brew', 'Non-Coffee', 'Pastry', 'Additional'];
        $bahanBakus = BahanBaku::orderBy('nama_Bahan', 'asc')->get();

        return view('admin.menu.form', [
            'isEdit' => false,
            'menu' => new Menu(['status_aktif' => 1]),
            'kategoriList' => $kategoriList,
            'bahanBakus' => $bahanBakus,
            'resepAwal' => [],
        ]);
    }

    // Simpan Menu Baru Beserta Resepnya
    public function store(Request $request)
    {
        $request->validate([
            'namaMenu' => 'required|string|max:100',
            'kategori' => 'required|in:Signature,Basic,Base Brew,Non-Coffee,Pastry,Additional',
            'harga' => 'required|numeric|min:0',
            'status_aktif' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'resep' => 'nullable|array',
            'resep.*.bahanID' => 'required|exists:bahan_baku,bahanID',
            'resep.*.jumlah' => 'required|numeric|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/menu'), $filename);
                $gambarPath = 'uploads/menu/' . $filename;
            }

            // 1. Simpan Data Menu Utama
            $menu = Menu::create([
                'namaMenu' => $request->namaMenu,
                'kategori' => $request->kategori,
                'harga' => $request->harga,
                'gambar' => $gambarPath,
                'status_aktif' => $request->status_aktif,
                'status_tersedia' => 1,
            ]);

            // 2. Simpan Rincian Komposisi Resep
            if ($request->has('resep')) {
                foreach ($request->resep as $item) {
                    Resep::create([
                        'menuID' => $menu->menuID,
                        'bahanID' => $item['bahanID'],
                        'jumlah' => $item['jumlah'],
                    ]);
                }
            }

            // 3. Evaluasi Ketersediaan Stok
            $menu->status_tersedia = $menu->cekKetersediaanStok() ? 1 : 0;
            $menu->save();

            return redirect()->route('admin.menu.index')->with('success_modal', true);
        });
    }

    // Frame 19: Formulir Edit Menu & Resep
    public function edit($id)
    {
        $menu = Menu::with('resep.bahanBaku')->findOrFail($id);
        $kategoriList = ['Signature', 'Basic', 'Base Brew', 'Non-Coffee', 'Pastry', 'Additional'];
        $bahanBakus = BahanBaku::orderBy('nama_Bahan', 'asc')->get();

        // Format data resep awal untuk Alpine.js
        $resepAwal = $menu->resep->map(function ($r) {
            return [
                'bahanID' => $r->bahanID,
                'jumlah' => $r->jumlah,
                'satuan' => $r->bahanBaku->satuan ?? '',
            ];
        });

        return view('admin.menu.form', [
            'isEdit' => true,
            'menu' => $menu,
            'kategoriList' => $kategoriList,
            'bahanBakus' => $bahanBakus,
            'resepAwal' => $resepAwal,
        ]);
    }

    // Update Menu & Komposisi Resep
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'namaMenu' => 'required|string|max:100',
            'kategori' => 'required|in:Signature,Basic,Base Brew,Non-Coffee,Pastry,Additional',
            'harga' => 'required|numeric|min:0',
            'status_aktif' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'resep' => 'nullable|array',
            'resep.*.bahanID' => 'required|exists:bahan_baku,bahanID',
            'resep.*.jumlah' => 'required|numeric|min:1',
        ]);

        return DB::transaction(function () use ($request, $menu) {
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/menu'), $filename);
                $menu->gambar = 'uploads/menu/' . $filename;
            }

            $menu->namaMenu = $request->namaMenu;
            $menu->kategori = $request->kategori;
            $menu->harga = $request->harga;
            $menu->status_aktif = $request->status_aktif;
            $menu->save();

            // 2. Perbarui Relasi Resep (Hapus resep lama lalu masukkan konfigurasi terbaru)
            Resep::where('menuID', $menu->menuID)->delete();
            if ($request->has('resep')) {
                foreach ($request->resep as $item) {
                    Resep::create([
                        'menuID' => $menu->menuID,
                        'bahanID' => $item['bahanID'],
                        'jumlah' => $item['jumlah'],
                    ]);
                }
            }

            // 3. Evaluasi Ulang Ketersediaan Stok
            $menu->load('resep.bahanBaku');
            $menu->status_tersedia = $menu->cekKetersediaanStok() ? 1 : 0;
            $menu->save();

            return redirect()->route('admin.menu.index')->with('success_modal', true);
        });
    }
}