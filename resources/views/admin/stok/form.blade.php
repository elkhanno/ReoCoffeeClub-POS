@extends('layouts.app')

@section('title', 'Form Kelola Stok Bahan Baku - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8F9FA]"
     x-data="stokApp({{ $bahan->stok }}, '{{ $isEdit ? 'edit' : 'tambah' }}')"
     x-cloak>

    <!-- Header Seragam -->
    <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.stok.index') }}" class="wf-btn-light px-3.5 py-1.5 text-xs font-bold inline-flex items-center gap-1.5 hover:border-orange-500 hover:text-orange-600">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <div class="h-4 w-[1px] bg-slate-300"></div>
            <span class="font-extrabold text-sm tracking-tight text-slate-900">Form {{ $isEdit ? 'Penyesuaian' : 'Tambah' }} Stok Bahan Baku</span>
        </div>
        <span class="text-xs text-orange-600 font-bold bg-orange-50 px-3 py-1 rounded-full border border-orange-200 hidden sm:inline-block">
            Reo Club Coffee
        </span>
    </header>

    <main class="flex-1 p-8 flex flex-col items-center">
        <div class="w-full max-w-4xl">
            
            <!-- Banner Keterangan Atas (Frame 15) -->
            <div class="wf-box p-3 bg-zinc-100 mb-6 text-xs text-zinc-700 border-l-4 border-l-[#18181B]">
                Gunakan form untuk menambah bahan baru atau memperbarui jumlah stok bahan baku.
            </div>

            @if($errors->any())
                <div class="bg-red-50 border-2 border-red-500 text-red-700 text-xs p-3 mb-6 font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Body Formulir (2 Kolom: Kiri Form Input, Kanan Panel Preview) -->
            <form id="formStok" 
                  action="{{ $isEdit ? route('admin.stok.update', $bahan->bahanID) : route('admin.stok.store') }}" 
                  method="POST">
                @csrf
                <input type="hidden" name="kode_bahan" value="{{ $bahan->kode_bahan }}">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- KOLOM KIRI (2 Kolom): Input Data Bahan -->
                    <div class="md:col-span-2 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold mb-1">Nama Bahan</label>
                                <input type="text" 
                                       name="nama_Bahan" 
                                       value="{{ old('nama_Bahan', $bahan->nama_Bahan) }}"
                                       {{ $isEdit ? 'readonly' : 'required' }}
                                       placeholder="Contoh: Biji Kopi Arabika" 
                                       class="wf-box w-full p-2 text-xs {{ $isEdit ? 'bg-zinc-100 cursor-not-allowed' : '' }} focus:outline-none focus:ring-1 focus:ring-black">
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1">Satuan</label>
                                @if($isEdit)
                                    <input type="text" name="satuan" value="{{ $bahan->satuan }}" readonly class="wf-box w-full p-2 text-xs bg-zinc-100 cursor-not-allowed">
                                @else
                                    <select name="satuan" required class="wf-box w-full p-2 text-xs focus:outline-none">
                                        <option value="">Pilih satuan</option>
                                        <option value="Gram">Gram</option>
                                        <option value="ml">ml (Mililiter)</option>
                                        <option value="Pcs">Pcs</option>
                                    </select>
                                @endif
                            </div>
                        </div>

                        @if($isEdit)
                            <!-- Mode Penyesuaian Stok (Edit) Sesuai Frame 15 -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold mb-1">Stok Saat Ini</label>
                                    <input type="text" value="{{ $bahan->stok }} {{ $bahan->satuan }}" readonly class="wf-box w-full p-2 text-xs bg-zinc-100 font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold mb-1">Jumlah Penyesuaian</label>
                                    <input type="number" 
                                           name="jumlah_penyesuaian" 
                                           x-model.number="jumlah" 
                                           placeholder="Contoh: 10" 
                                           min="1" 
                                           required 
                                           class="wf-box w-full p-2 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold mb-1">Jenis Penyesuaian</label>
                                <select name="jenis_penyesuaian" x-model="jenis" class="wf-box w-full p-2 text-xs focus:outline-none">
                                    <option value="tambah">Tambah Stok</option>
                                    <option value="kurang">Kurang Stok</option>
                                </select>
                            </div>
                        @else
                            <!-- Mode Tambah Baru -->
                            <div>
                                <label class="block text-xs font-bold mb-1">Stok Awal</label>
                                <input type="number" 
                                       name="stok" 
                                       x-model.number="jumlah" 
                                       placeholder="Contoh: 500" 
                                       min="0" 
                                       required 
                                       class="wf-box w-full p-2 text-xs focus:outline-none focus:ring-1 focus:ring-black">
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-bold mb-1">Keterangan</label>
                            <textarea name="keterangan" 
                                      rows="3" 
                                      placeholder="Contoh: Pembelian bahan, stok opname, dll." 
                                      class="wf-box w-full p-2 text-xs focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                        </div>
                    </div>

                    <!-- KOLOM KANAN (1 Kolom): Panel Preview Perubahan Stok (Frame 15) -->
                    <div class="wf-box p-4 bg-zinc-50 flex flex-col justify-between shadow-sm">
                        <div>
                            <h4 class="font-bold text-xs border-b border-zinc-300 pb-2 mb-3">Preview Perubahan Stok</h4>
                            
                            <div class="text-[11px] text-zinc-500 mb-0.5">Stok Saat Ini</div>
                            <div class="text-2xl font-extrabold text-black mb-4" x-text="stokAwal"></div>

                            <div class="border-t border-dashed border-zinc-300 pt-3">
                                <div class="text-[11px] text-zinc-600 mb-1" x-text="previewLabel"></div>
                                
                                <!-- Kotak Kalkulasi Rumus (Persis Frame 15: 25 + 10 = 35) -->
                                <div class="wf-box p-2.5 bg-white text-center font-extrabold text-sm mb-3" 
                                     :class="stokAkhir < 0 ? 'text-red-600 border-red-500' : 'text-zinc-900'"
                                     x-text="formulaText">
                                </div>

                                <template x-if="stokAkhir < 0">
                                    <div class="text-[11px] text-red-600 font-bold mb-2">
                                        ⚠️ Pengurangan melebihi stok yang ada!
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="text-[10px] text-zinc-500 space-y-1 border-t border-zinc-200 pt-3">
                            <p>Stok akhir dihitung setelah data disimpan.</p>
                            <p>Menu terkait akan mengikuti ketersediaan stok terbaru.</p>
                        </div>
                    </div>

                </div>

                <!-- Tombol Navigasi Bawah (Frame 15) -->
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-zinc-300">
                    <a href="{{ route('admin.stok.index') }}" class="wf-btn-light px-6 py-2 text-xs font-bold">
                        BATAL
                    </a>
                    <button type="submit" 
                            :disabled="stokAkhir < 0"
                            class="wf-btn-dark px-6 py-2 text-xs font-bold disabled:opacity-40 disabled:cursor-not-allowed">
                        SIMPAN DATA
                    </button>
                </div>
            </form>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    function stokApp(currentStock, mode) {
        return {
            stokAwal: currentStock,
            jenis: 'tambah',
            jumlah: null,

            get stokAkhir() {
                if (!this.jumlah) return this.stokAwal;
                if (mode === 'tambah') return this.jumlah;
                return this.jenis === 'tambah' 
                    ? (this.stokAwal + this.jumlah) 
                    : (this.stokAwal - this.jumlah);
            },

            get previewLabel() {
                if (!this.jumlah) return 'Belum ada jumlah dimasukkan';
                if (mode === 'tambah') return 'Menambahkan bahan baru:';
                return this.jenis === 'tambah' 
                    ? `Contoh jika menambah ${this.jumlah} unit:` 
                    : `Contoh jika mengurangi ${this.jumlah} unit:`;
            },

            get formulaText() {
                if (!this.jumlah) return `${this.stokAwal}`;
                if (mode === 'tambah') return `${this.jumlah}`;
                const operator = this.jenis === 'tambah' ? '+' : '-';
                return `${this.stokAwal} ${operator} ${this.jumlah} = ${this.stokAkhir}`;
            }
        }
    }
</script>
@endpush