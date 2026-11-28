{{-- ════════════════════════════════════════════════════════════════
     HALAMAN POS (Kasir) — Pilih barang, atur keranjang, bayar
     Taruh di: resources/views/kasir/pos.blade.php
     ════════════════════════════════════════════════════════════════ --}}
@extends('layouts.app')


@section('title', 'Transaksi Kasir — Shanum Elektrik')
@section('page-title', 'Transaksi Kasir')
@section('breadcrumb', 'Shanum Elektrik / Penjualan / Transaksi')

@section('content')
<div x-data="posApp()" x-cloak class="max-w-[1180px] mx-auto">

    {{-- ── Header halaman: judul, info kasir, nomor invoice ── --}}
    <div class="flex items-start justify-between gap-4 mb-5">
        <div class="flex items-start gap-3">
            {{-- Hamburger khusus mobile (topbar disembunyikan di halaman ini) --}}
            <button type="button" @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden mt-1 p-2 rounded-lg cursor-pointer" style="color:#162447; background-color:#EDE5D4;">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div>
                <h1 class="text-3xl font-bold tracking-tight" style="color:#162447;">Transaksi Baru</h1>
                <p class="text-sm mt-0.5" style="color:#6b7a99;">
                    Kasir: {{ auth()->user()->name }} · {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </div>
        <span class="shrink-0 px-5 py-3 rounded-xl text-sm font-bold" style="background-color:#EDE5D4; color:#162447;">
            {{ $noInvoice }}
        </span>
    </div>

    {{-- Pesan error validasi --}}
    @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded-xl text-sm" style="background-color:#fef2f2; border:1px solid #fca5a5; color:#991b1b;">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_26rem] gap-5 items-start">

        {{-- ══════════ KOLOM KIRI — cari, filter, kartu barang ══════════ --}}
        <div class="space-y-4">

            {{-- Kartu pencarian + filter (label di atas input) --}}
            <div class="rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-[1fr_15rem] gap-4"
                 style="background-color:#FBF8F1; border:1px solid #EDE5D4;">
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#162447;">Cari barang</label>
                    <input type="text" x-model="cari" placeholder="Nama atau kode barang"
                           class="w-full px-4 py-2.5 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#162447]/30"
                           style="border:1px solid #DDD3BE; color:#162447;">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#162447;">Kategori</label>
                    <select x-model="filterKategori"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#162447]/30"
                            style="border:1px solid #DDD3BE; color:#162447;">
                        <option value="">Semua kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Grid kartu barang: 2 kolom --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <template x-for="barang in barangFiltered" :key="barang.id">
                    <div class="rounded-2xl p-4 flex flex-col" style="background-color:#FBF8F1; border:1px solid #EDE5D4;">
                        <p class="text-xs truncate" style="color:#8a94a8;"
                           x-text="barang.kode_barang + ' · ' + (barang.kategori ? barang.kategori.nama : '-')"></p>
                        <p class="text-base font-semibold mt-1 leading-snug" style="color:#162447;" x-text="barang.nama_barang"></p>
                        <p class="text-lg font-bold mt-1" style="color:#162447;" x-text="formatRupiah(barang.harga_jual)"></p>

                        <div class="mt-2">
                            <span class="inline-block text-xs px-2.5 py-0.5 rounded-full font-semibold"
                                  :style="badgeStyle(barang)" x-text="'Stok ' + barang.stok"></span>
                        </div>

                        <button type="button" @click="tambahKeKeranjang(barang)"
                                class="mt-3 w-full py-2.5 rounded-lg text-sm font-semibold cursor-pointer transition-colors"
                                style="background-color:#162447; color:#ffffff;"
                                onmouseover="this.style.backgroundColor='#1e3060';"
                                onmouseout="this.style.backgroundColor='#162447';">
                            Tambah ke keranjang
                        </button>
                    </div>
                </template>
            </div>

            <div x-show="barangFiltered.length === 0" class="text-center py-12">
                <p class="text-sm" style="color:#8a9bb5;">Tidak ada barang yang cocok.</p>
            </div>
        </div>

        {{-- ══════════ KOLOM KANAN — keranjang & pembayaran ══════════ --}}
        <div class="rounded-2xl p-5 lg:sticky lg:top-4" style="background-color:#FBF8F1; border:1px solid #EDE5D4;">
            <h2 class="text-xl font-bold" style="color:#162447;">Keranjang</h2>

            {{-- Daftar item --}}
            <div class="mt-3">
                <template x-for="(item, index) in keranjang" :key="item.barang_id">
                    <div class="py-3" style="border-bottom:1px solid #EDE5D4;">
                        <div class="flex justify-between items-start gap-3">
                            <p class="text-sm font-semibold" style="color:#162447;" x-text="item.nama"></p>
                            <p class="text-sm font-semibold whitespace-nowrap" style="color:#162447;"
                               x-text="formatRupiah(item.harga * item.qty)"></p>
                        </div>
                        <div class="flex justify-between items-center mt-1.5">
                            <p class="text-xs" style="color:#8a94a8;" x-text="formatRupiah(item.harga) + ' per pcs'"></p>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="kurangiQty(index)"
                                        class="w-8 h-8 rounded-lg flex items-center justify-center bg-white cursor-pointer"
                                        style="border:1px solid #DDD3BE; color:#162447;">−</button>
                                <span class="text-sm font-semibold w-4 text-center" style="color:#162447;" x-text="item.qty"></span>
                                <button type="button" @click="tambahQty(index)" :disabled="item.qty >= item.stok"
                                        class="w-8 h-8 rounded-lg flex items-center justify-center bg-white cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                                        style="border:1px solid #DDD3BE; color:#162447;">+</button>
                            </div>
                        </div>
                    </div>
                </template>

                <div x-show="keranjang.length === 0" class="py-8 text-center">
                    <p class="text-sm" style="color:#8a9bb5;">Keranjang masih kosong</p>
                </div>
            </div>

            {{-- Subtotal & total --}}
            <div class="mt-3 space-y-1.5">
                <div class="flex justify-between text-sm" style="color:#6b7a99;">
                    <span x-text="'Subtotal (' + totalQty + ' item)'"></span>
                    <span x-text="formatRupiah(totalHarga)"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold" style="color:#162447;">Total</span>
                    <span class="text-xl font-bold" style="color:#162447;" x-text="formatRupiah(totalHarga)"></span>
                </div>
            </div>

            {{-- Uang tunai --}}
            <div class="mt-4">
                <label class="block text-sm font-semibold mb-1.5" style="color:#162447;">Uang tunai diterima</label>
                <input type="text" inputmode="numeric" autocomplete="off"
                       :value="bayarTampil" @input="onInputBayar($event)" placeholder="Rp 0"
                       class="w-full px-4 py-3 rounded-lg text-lg font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-[#162447]/30"
                       style="border:1px solid #DDD3BE; color:#162447;">
            </div>

            {{-- Kembalian / kurang --}}
            <div class="mt-3 flex justify-between items-center px-4 py-3 rounded-xl"
                 :style="kembalian >= 0 ? 'background-color:#d9eedf; color:#166534;' : 'background-color:#fee2e2; color:#991b1b;'">
                <span class="text-sm font-semibold" x-text="kembalian >= 0 ? 'Kembalian' : 'Kurang'"></span>
                <span class="text-xl font-bold" x-text="formatRupiah(Math.abs(kembalian))"></span>
            </div>

            {{-- Form bayar --}}
            <form method="POST" action="{{ route('kasir.store') }}" class="mt-3">
                @csrf
                <template x-for="(item, i) in keranjang" :key="'f'+item.barang_id">
                    <div>
                        <input type="hidden" :name="'items['+i+'][barang_id]'" :value="item.barang_id">
                        <input type="hidden" :name="'items['+i+'][qty]'" :value="item.qty">
                    </div>
                </template>
                <input type="hidden" name="bayar" :value="bayar">

                <button type="submit" :disabled="!bisaBayar"
                        class="w-full py-3.5 rounded-xl text-base font-semibold transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                        style="background-color:#162447; color:#ffffff;"
                        onmouseover="if(!this.disabled) this.style.backgroundColor='#1e3060';"
                        onmouseout="this.style.backgroundColor='#162447';">
                    Bayar dan simpan transaksi
                </button>
            </form>

            <p class="mt-3 text-xs leading-relaxed" style="color:#6b7a99;">
                Setelah disimpan, stok barang berkurang otomatis dan transaksi masuk ke riwayat.
            </p>
        </div>
    </div>
</div>

<script>
function posApp() {
    return {
        semuaBarang: @json($barangs),
        kategoris: @json($kategoris),

        cari: '',
        filterKategori: '',
        keranjang: [],

        bayar: 0,          // angka murni (dikirim ke server)
        bayarTampil: '',   // teks berformat "Rp 150.000" (hanya tampilan)

        get barangFiltered() {
            let hasil = this.semuaBarang;
            if (this.cari) {
                const q = this.cari.toLowerCase();
                hasil = hasil.filter(b =>
                    b.nama_barang.toLowerCase().includes(q) ||
                    b.kode_barang.toLowerCase().includes(q)
                );
            }
            if (this.filterKategori) {
                const katId = parseInt(this.filterKategori);
                hasil = hasil.filter(b => b.kategori_id === katId);
            }
            return hasil;
        },

        get totalHarga() {
            return this.keranjang.reduce((s, i) => s + i.harga * i.qty, 0);
        },
        get totalQty() {
            return this.keranjang.reduce((s, i) => s + i.qty, 0);
        },
        get kembalian() {
            return (this.bayar || 0) - this.totalHarga;
        },
        get bisaBayar() {
            return this.keranjang.length > 0 && this.totalHarga > 0 && this.bayar >= this.totalHarga;
        },

        tambahKeKeranjang(barang) {
            const ada = this.keranjang.find(k => k.barang_id === barang.id);
            if (ada) {
                if (ada.qty < barang.stok) ada.qty++;
            } else {
                this.keranjang.push({
                    barang_id: barang.id,
                    nama: barang.nama_barang,
                    harga: parseFloat(barang.harga_jual),
                    qty: 1,
                    stok: barang.stok,
                });
            }
        },
        tambahQty(i) {
            if (this.keranjang[i].qty < this.keranjang[i].stok) this.keranjang[i].qty++;
        },
        kurangiQty(i) {
            if (this.keranjang[i].qty > 1) this.keranjang[i].qty--;
            else this.hapusItem(i);
        },
        hapusItem(i) {
            this.keranjang.splice(i, 1);
        },

        // Ketik angka saja → otomatis jadi "Rp 150.000"
        onInputBayar(e) {
            const digit = e.target.value.replace(/\D/g, '');
            this.bayar = digit ? parseInt(digit, 10) : 0;
            this.bayarTampil = digit ? this.formatRupiah(this.bayar) : '';
            e.target.value = this.bayarTampil;
        },

        formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        },

        // Hijau = aman, kuning = menipis, merah = hampir habis (≤ 5)
        badgeStyle(b) {
            if (b.stok <= 5) return 'background-color:#fee2e2; color:#991b1b;';
            if (b.status_stok_label === 'menipis') return 'background-color:#fef3c7; color:#92400e;';
            return 'background-color:#dcfce7; color:#166534;';
        }
    }
}
</script>
@endsection
