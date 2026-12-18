@extends('layouts.app')

@section('title', 'Form Kelola Menu - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]"
     x-data="menuFormApp({{ Js::from($bahanBakus) }}, {{ Js::from($resepAwal) }})"
     x-cloak>

    <!-- Header Seragam -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu.index') }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Form {{ $isEdit ? 'Edit' : 'Tambah' }} Menu</span>
        </div>
        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-3 py-1 rounded-full border border-orange-200 hidden sm:inline-block">
            Reo Club Coffee
        </span>
    </header>

    <main class="flex-1 p-8 flex flex-col items-center">
        <div class="w-full max-w-5xl">
            
            <!-- Banner Keterangan Atas (Frame 19) -->
            <div class="wf-box p-3 bg-zinc-100 mb-6 text-xs text-zinc-700 border-l-4 border-l-[#18181B]">
                Admin dapat menambah menu baru atau memperbarui menu dan komposisi resep.
            </div>

            @if($errors->any())
                <div class="bg-red-50 border-2 border-red-500 text-red-700 text-xs p-3 mb-6 font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ $isEdit ? route('admin.menu.update', $menu->menuID) : route('admin.menu.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- PANEL KIRI (Frame 19): Identitas Menu -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Nama Menu</label>
                            <input type="text" 
                                   name="namaMenu" 
                                   value="{{ old('namaMenu', $menu->namaMenu) }}" 
                                   placeholder="Contoh: Mocha Delight" 
                                   required 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Kategori</label>
                            <select name="kategori" required class="wf-box w-full p-2.5 text-xs focus:outline-none">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Harga (Rp)</label>
                            <input type="number" 
                                   name="harga" 
                                   value="{{ old('harga', $menu->harga) }}" 
                                   placeholder="Contoh: 23000" 
                                   min="0" 
                                   required 
                                   class="wf-box w-full p-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <div>
                            <label class="block text-xs font-bold mb-1">Status Menu</label>
                            <select name="status_aktif" class="wf-box w-full p-2.5 text-xs focus:outline-none">
                                <option value="1" {{ old('status_aktif', $menu->status_aktif) == 1 ? 'selected' : '' }}>Aktif (Tampil di POS)</option>
                                <option value="0" {{ old('status_aktif', $menu->status_aktif) == 0 ? 'selected' : '' }}>Nonaktif (Sembunyikan dari POS)</option>
                            </select>
                        </div>

                        <!-- Kotak Unggah Gambar Menu (Frame 19) -->
                        <div>
                            <label class="block text-xs font-bold mb-1">Gambar Menu</label>
                            <div class="wf-box p-6 border-dashed border-2 border-zinc-400 bg-zinc-50 text-center cursor-pointer hover:bg-zinc-100 transition relative">
                                <input type="file" 
                                       name="gambar" 
                                       accept="image/png, image/jpeg, image/jpg" 
                                       class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                                <div class="text-xl mb-1">＋</div>
                                <div class="font-bold text-xs text-zinc-800">Unggah gambar menu (JPG / PNG)</div>
                                <div class="text-[10px] text-zinc-400 mt-1">Maksimum 2 MB</div>
                            </div>
                            @if($menu->gambar)
                                <div class="text-[11px] text-zinc-500 mt-1">
                                    Gambar saat ini: <a href="{{ asset($menu->gambar) }}" target="_blank" class="underline font-semibold">Lihat Gambar</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- PANEL KANAN (Frame 19): Komposisi Resep Menu -->
                    <div class="wf-box p-6 bg-white flex flex-col justify-between shadow-sm">
                        <div>
                            <div class="flex justify-between items-center border-b-2 border-[#18181B] pb-2 mb-4">
                                <h3 class="font-bold text-sm">Resep Menu</h3>
                                <button type="button" 
                                        @click="tambahBahan()" 
                                        class="wf-btn-light px-3 py-1 text-xs font-bold flex items-center gap-1 shadow-sm">
                                    + Tambah Bahan
                                </button>
                            </div>

                            <!-- Tabel Interaktif Resep (Frame 19) -->
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs border-collapse">
                                    <thead>
                                        <tr class="bg-zinc-100 border-b border-zinc-300 font-bold text-zinc-700">
                                            <th class="p-2 border-r border-zinc-200">Bahan Baku</th>
                                            <th class="p-2 border-r border-zinc-200 w-24">Jumlah</th>
                                            <th class="p-2 border-r border-zinc-200 w-20 text-center">Satuan</th>
                                            <th class="p-2 text-center w-16">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-200">
                                        <template x-if="resepList.length === 0">
                                            <tr>
                                                <td colspan="4" class="p-6 text-center text-zinc-400 text-xs italic">
                                                    Belum ada bahan baku dalam resep ini.<br>Klik "+ Tambah Bahan" di atas.
                                                </td>
                                            </tr>
                                        </template>

                                        <template x-for="(item, index) in resepList" :key="index">
                                            <tr>
                                                <!-- Dropdown Bahan Baku -->
                                                <td class="p-2 border-r border-zinc-200">
                                                    <select :name="'resep[' + index + '][bahanID]'" 
                                                            x-model="item.bahanID" 
                                                            @change="updateSatuan(index)" 
                                                            required 
                                                            class="wf-box w-full p-1.5 text-xs focus:outline-none">
                                                        <option value="">Pilih Bahan</option>
                                                        <template x-for="bb in masterBahan" :key="bb.bahanID">
                                                            <option :value="bb.bahanID" 
                                                                    :selected="bb.bahanID == item.bahanID" 
                                                                    x-text="bb.nama_Bahan"></option>
                                                        </template>
                                                    </select>
                                                </td>

                                                <!-- Input Takaran Jumlah -->
                                                <td class="p-2 border-r border-zinc-200">
                                                    <input type="number" 
                                                           :name="'resep[' + index + '][jumlah]'" 
                                                           x-model.number="item.jumlah" 
                                                           placeholder="10" 
                                                           min="1" 
                                                           required 
                                                           class="wf-box w-full p-1.5 text-xs text-center focus:outline-none focus:ring-1 focus:ring-black">
                                                </td>

                                                <!-- Label Satuan Otomatis -->
                                                <td class="p-2 border-r border-zinc-200 text-center font-semibold text-zinc-600 text-[11px]" 
                                                    x-text="item.satuan || '-'">
                                                </td>

                                                <!-- Tombol Hapus Baris -->
                                                <td class="p-2 text-center">
                                                    <button type="button" 
                                                            @click="hapusBahan(index)" 
                                                            class="text-red-600 hover:text-red-800 font-bold text-xs">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Keterangan Resep Bawah (Frame 19) -->
                        <div class="mt-6 pt-3 border-t border-zinc-200 text-[10px] text-zinc-500 italic">
                            Resep menentukan pemotongan stok setelah transaksi dibayar.
                        </div>
                    </div>

                </div>

                <!-- Tombol Navigasi Bawah (Frame 19) -->
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-zinc-300">
                    <a href="{{ route('admin.menu.index') }}" class="wf-btn-light px-8 py-2 text-xs font-bold">
                        BATAL
                    </a>
                    <button type="submit" class="wf-btn-dark px-8 py-2 text-xs font-bold">
                        SIMPAN MENU
                    </button>
                </div>
            </form>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    function menuFormApp(masterBahanData, resepAwalData) {
        return {
            masterBahan: masterBahanData,
            resepList: resepAwalData.length > 0 ? resepAwalData : [],

            tambahBahan() {
                this.resepList.push({
                    bahanID: '',
                    jumlah: 1,
                    satuan: ''
                });
            },

            hapusBahan(index) {
                this.resepList.splice(index, 1);
            },

            updateSatuan(index) {
                const selectedId = this.resepList[index].bahanID;
                const bahan = this.masterBahan.find(b => b.bahanID == selectedId);
                this.resepList[index].satuan = bahan ? bahan.satuan : '';
            }
        }
    }
</script>
@endpush