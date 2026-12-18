@extends('layouts.app')

@section('title', 'POS Kasir - Reo Club Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F8FAFC]" 
     x-data="posApp({{ Js::from($menus) }})" 
     x-cloak>

    <!-- Header POS Kasir dengan Logo Resmi -->
    <header class="bg-white border-b border-slate-200 px-6 py-2.5 flex justify-between items-center z-10 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg overflow-hidden bg-black p-1 flex items-center justify-center border border-slate-300 shadow-sm">
                <img src="{{ asset('images/logo.png') }}" alt="Reo Club Coffee" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="font-extrabold text-sm tracking-tight text-slate-900 block leading-none">REO CLUB COFFEE</span>
                <span class="text-[10px] font-semibold text-orange-600 tracking-wider uppercase">Kasir Terminal</span>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block">
                <span class="text-[11px] text-slate-400 block leading-none">Kasir yang bertugas</span>
                <span class="text-xs font-bold text-slate-800">{{ Auth::user()->nama }}</span>
            </div>
            
            <!-- Tombol Riwayat Pesanan dengan Ikon SVG Jam / History -->
            <a href="{{ route('kasir.riwayat') }}" class="wf-btn-light px-3.5 py-2 text-xs font-bold flex items-center gap-2 shadow-sm hover:border-orange-500">
                <svg class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>Riwayat Pesanan</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-3.5 py-2 text-xs font-bold bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 rounded-lg transition border border-slate-200">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    @if(session('error'))
        <div class="bg-red-50 border-b border-red-200 text-red-700 text-xs px-6 py-2.5 font-semibold text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- Body Utama: Kiri (Katalog Menu) + Kanan (Keranjang) -->
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden">
        
        <!-- KOLOM KIRI (Katalog Menu) -->
        <section class="w-full md:w-2/3 p-6 overflow-y-auto flex flex-col">
            <!-- Filter Kategori Menu -->
            <div class="flex flex-wrap gap-2 mb-6">
                <template x-for="kat in kategoriList" :key="kat">
                    <button type="button" 
                            @click="kategoriAktif = kat"
                            :class="kategoriAktif === kat 
                                ? 'bg-orange-600 text-white shadow-sm shadow-orange-300 border-orange-600' 
                                : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                            class="px-4 py-2 text-xs font-bold rounded-lg border transition-all"
                            x-text="kat">
                    </button>
                </template>
            </div>

            <!-- Grid Menu Produk -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <template x-for="menu in filteredMenus" :key="menu.menuID">
                    <div>
                        <!-- Kartu Menu TERSEDIA -->
                        <div x-show="menu.is_available" 
                             @click="addToCart(menu)"
                             class="wf-box p-3.5 cursor-pointer hover:border-orange-500 hover:shadow-md transition-all flex flex-col items-center text-center group relative overflow-hidden">
                            <div class="w-full h-28 bg-gradient-to-tr from-slate-100 to-slate-200/80 rounded-lg mb-3 flex items-center justify-center group-hover:scale-105 transition duration-200 border border-slate-200">
                                <!-- Vektor Cangkir Kopi Modern -->
                                <svg class="w-8 h-8 text-slate-400 group-hover:text-orange-500 transition duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8ZM6 2v2M10 2v2M14 2v2" />
                                </svg>
                            </div>
                            <span class="font-bold text-xs text-slate-900 mb-1 group-hover:text-orange-600 transition" x-text="menu.namaMenu"></span>
                            <span class="text-xs font-extrabold text-orange-600" x-text="formatRupiah(menu.harga)"></span>
                        </div>

                        <!-- Kartu Menu KOSONG (Auto-Disable via Resep) -->
                        <div x-show="!menu.is_available" 
                             class="wf-box p-3.5 bg-slate-100/70 border-slate-200 relative flex flex-col items-center text-center cursor-not-allowed select-none opacity-75">
                            <div class="absolute inset-0 flex items-center justify-center z-10">
                                <span class="bg-red-600 text-white text-[10px] font-black px-2.5 py-1 rounded rotate-[-8deg] tracking-wider uppercase shadow-md border border-white">
                                    STOK KOSONG
                                </span>
                            </div>
                            <div class="w-full h-28 bg-slate-200/60 rounded-lg mb-3 flex items-center justify-center">
                                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h1a4 4 0 1 1 0 8h-1M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8ZM6 2v2M10 2v2M14 2v2" />
                                </svg>
                            </div>
                            <span class="font-bold text-xs text-slate-400 mb-1" x-text="menu.namaMenu"></span>
                            <span class="text-xs font-semibold text-slate-400" x-text="formatRupiah(menu.harga)"></span>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- KOLOM KANAN (Keranjang Pesanan) -->
        <aside class="w-full md:w-1/3 bg-white p-6 border-l border-slate-200 flex flex-col justify-between shadow-sm">
            <div>
                <div class="flex justify-between items-center border-b border-slate-200 pb-3 mb-4">
                    <h3 class="font-extrabold text-sm text-slate-900 tracking-tight">
                        Keranjang Pesanan
                    </h3>
                    <span class="text-[11px] font-bold text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full" x-text="cart.length + ' Item'"></span>
                </div>

                <!-- List Item Pesanan -->
                <div class="space-y-3 max-h-[360px] overflow-y-auto pr-1">
                    <template x-if="cart.length === 0">
                        <div class="text-center py-16 text-slate-400 text-xs italic">
                            Belum ada pesanan yang dipilih.<br>Klik menu di sebelah kiri.
                        </div>
                    </template>

                    <template x-for="(item, index) in cart" :key="item.menuID">
                        <div class="flex justify-between items-center text-xs p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                            <div class="flex-1">
                                <div class="font-bold text-slate-900" x-text="item.namaMenu"></div>
                                <div class="text-orange-600 font-semibold text-[11px]" x-text="formatRupiah(item.harga)"></div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="decreaseQty(index)" class="w-6 h-6 bg-white border border-slate-300 rounded flex items-center justify-center font-bold text-xs hover:bg-slate-100 transition">-</button>
                                <span class="font-extrabold w-5 text-center text-xs" x-text="item.qty"></span>
                                <button type="button" @click="increaseQty(index)" class="w-6 h-6 bg-white border border-slate-300 rounded flex items-center justify-center font-bold text-xs hover:bg-slate-100 transition">+</button>
                            </div>
                            <div class="w-20 text-right font-extrabold text-slate-900 ml-2" x-text="formatRupiah(item.harga * item.qty)"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Total Belanja & Tombol Aksi -->
            <div class="border-t border-slate-200 pt-4 mt-4">
                <div class="flex justify-between items-center mb-5">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pembayaran</span>
                    <span class="text-xl font-black text-slate-900" x-text="formatRupiah(totalCart)"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <button type="button" 
                            @click="clearCart()" 
                            :disabled="cart.length === 0"
                            class="wf-btn-light py-2.5 text-xs font-bold uppercase disabled:opacity-40 disabled:cursor-not-allowed">
                        BATAL
                    </button>

                    <!-- Form Pengiriman Checkout -->
                    <form action="{{ route('kasir.pos.checkout') }}" method="POST" class="w-full">
                        @csrf
                        <template x-for="(item, idx) in cart" :key="item.menuID">
                            <div>
                                <input type="hidden" :name="'items[' + idx + '][menuID]'" :value="item.menuID">
                                <input type="hidden" :name="'items[' + idx + '][qty]'" :value="item.qty">
                            </div>
                        </template>

                        <button type="submit" 
                                :disabled="cart.length === 0"
                                class="wf-btn-dark w-full py-2.5 text-xs font-bold uppercase tracking-wider disabled:opacity-40 disabled:cursor-not-allowed shadow-md">
                            BAYAR SEKARANG
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function posApp(menusData) {
        return {
            menus: menusData,
            kategoriList: ['Semua', 'Signature', 'Basic', 'Base Brew', 'Non-Coffee', 'Pastry'],
            kategoriAktif: 'Semua',
            cart: [],

            get filteredMenus() {
                if (this.kategoriAktif === 'Semua') {
                    return this.menus;
                }
                return this.menus.filter(m => m.kategori === this.kategoriAktif);
            },

            get totalCart() {
                return this.cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            },

            addToCart(menu) {
                if (!menu.is_available) return;
                const existing = this.cart.find(c => c.menuID === menu.menuID);
                if (existing) {
                    existing.qty++;
                } else {
                    this.cart.push({
                        menuID: menu.menuID,
                        namaMenu: menu.namaMenu,
                        harga: menu.harga,
                        qty: 1
                    });
                }
            },

            increaseQty(index) {
                this.cart[index].qty++;
            },

            decreaseQty(index) {
                if (this.cart[index].qty > 1) {
                    this.cart[index].qty--;
                } else {
                    this.cart.splice(index, 1);
                }
            },

            clearCart() {
                this.cart = [];
            },

            formatRupiah(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
            }
        }
    }
</script>
@endpush