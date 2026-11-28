
@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Shanum Elektrik')
@section('page-title', 'Penjualan')
@section('breadcrumb', 'Shanum Elektrik / Penjualan / Riwayat')

@section('content')

<div class="space-y-5">

    {{-- JUDUL --}}
    <div>
        <h2 class="text-3xl font-bold" style="color:#162447;">
            Riwayat Transaksi
        </h2>
        <p class="text-sm mt-1" style="color:#718096;">
            Riwayat transaksi penjualan yang telah dilakukan.
        </p>
    </div>

    {{-- FILTER TRANSAKSI --}}
    <div class="rounded-2xl p-5"
         style="background:#FCF9F2;border:1px solid #EDE5D4;">

        <form method="GET"
              action="{{ route('kasir.riwayat') }}"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-12 gap-3">

            <div class="xl:col-span-4">
                <label class="block text-sm font-semibold mb-2"
                       style="color:#162447;">
                    Cari transaksi
                </label>

                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="No. invoice atau nama barang"
                       class="w-full rounded-xl px-3 py-3 text-sm bg-white"
                       style="border:1px solid #D8CEBB;">
            </div>

            <div class="xl:col-span-2">
                <label class="block text-sm font-semibold mb-2"
                       style="color:#162447;">
                    Filter kategori barang
                </label>

                <select name="kategori_id"
                        class="w-full rounded-xl px-3 py-3 text-sm bg-white"
                        style="border:1px solid #D8CEBB;">

                    <option value="">Semua kategori</option>

                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="xl:col-span-2">
                <label class="block text-sm font-semibold mb-2"
                       style="color:#162447;">
                    Dari tanggal
                </label>

                <input type="date"
                       name="dari_tanggal"
                       value="{{ request('dari_tanggal') }}"
                       class="w-full rounded-xl px-3 py-3 text-sm bg-white"
                       style="border:1px solid #D8CEBB;">
            </div>

            <div class="xl:col-span-2">
                <label class="block text-sm font-semibold mb-2"
                       style="color:#162447;">
                    Sampai tanggal
                </label>

                <input type="date"
                       name="sampai_tanggal"
                       value="{{ request('sampai_tanggal') }}"
                       class="w-full rounded-xl px-3 py-3 text-sm bg-white"
                       style="border:1px solid #D8CEBB;">
            </div>

            <div class="xl:col-span-2 flex items-end">
                <button type="submit"
                        class="w-full rounded-xl py-3 font-semibold text-sm"
                        style="background:#EDE1C7;color:#162447;">
                    Terapkan
                </button>
            </div>

            @if(request()->hasAny([
                'cari',
                'kategori_id',
                'dari_tanggal',
                'sampai_tanggal'
            ]))
                <div class="xl:col-span-12">
                    <a href="{{ route('kasir.riwayat') }}"
                       class="text-sm underline"
                       style="color:#718096;">
                        Reset filter
                    </a>
                </div>
            @endif

        </form>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="rounded-2xl overflow-hidden"
         style="background:#FCF9F2;border:1px solid #EDE5D4;">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>
                    <tr style="color:#64748b;border-bottom:1px solid #E5DCCB;">

                        <th class="px-4 py-4 text-left whitespace-nowrap">
                            No. invoice
                        </th>

                        <th class="px-4 py-4 text-left whitespace-nowrap">
                            Waktu
                        </th>

                        <th class="px-4 py-4 text-left whitespace-nowrap">
                            Dilayani oleh
                        </th>

                        <th class="px-4 py-4 text-left">
                            Barang
                        </th>

                        <th class="px-4 py-4 text-right">
                            Total
                        </th>

                        <th class="px-4 py-4 text-right">
                            Bayar
                        </th>

                        <th class="px-4 py-4 text-right">
                            Kembalian
                        </th>

                        <th class="px-4 py-4 text-center">
                            Status
                        </th>

                        <th class="px-4 py-4 text-center">
                            Aksi
                        </th>

                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksis as $trx)

                        <tr class="hover:bg-white transition-colors"
                            style="border-bottom:1px solid #EDE5D4;">

                            <td class="px-4 py-4 font-semibold whitespace-nowrap"
                                style="color:#162447;">
                                {{ $trx->no_invoice }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap"
                                style="color:#64748b;">
                                {{ $trx->created_at->format('d M, H.i') }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap"
                                style="color:#334155;">
                                {{ $trx->kasir->name ?? '-' }}
                                  @if($trx->kasir) 
                                    <span class="text-xs" style="color:#8a9bb5;">· {{ ucwords(str_replace('_', ' ', $trx->kasir->role)) }}</span>
                                  @endif 
                            </td>

                            <td class="px-4 py-4"
                                style="color:#334155;min-width:180px;">

                                @php
                                    $namaBarang = $trx->details
                                        ->pluck('nama_barang');
                                @endphp

                                {{ $namaBarang->first() ?? '-' }}

                                @if($namaBarang->count() > 1)
                                    <span style="color:#718096;">
                                        + {{ $namaBarang->count() - 1 }} lainnya
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-4 text-right font-bold whitespace-nowrap"
                                style="color:#162447;">
                                Rp{{ number_format($trx->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4 text-right whitespace-nowrap"
                                style="color:#334155;">
                                Rp{{ number_format($trx->bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4 text-right whitespace-nowrap"
                                style="color:#334155;">
                                Rp{{ number_format($trx->kembalian, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold"
                                      style="background:#D8EDDF;color:#166534;">
                                    Selesai
                                </span>
                            </td>

                            <td class="px-4 py-4 text-center">
                                <a href="{{ route('kasir.show', $trx) }}"
                                   class="font-semibold underline whitespace-nowrap"
                                   style="color:#162447;">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9"
                                class="text-center py-12"
                                style="color:#718096;">
                                Belum ada transaksi yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="px-5 py-4 flex flex-col sm:flex-row
                    justify-between items-center gap-3"
             style="border-top:1px solid #EDE5D4;">

            <p class="text-sm" style="color:#718096;">
                Menampilkan
                {{ $transaksis->firstItem() ?? 0 }}
                sampai
                {{ $transaksis->lastItem() ?? 0 }}
                dari
                {{ $transaksis->total() }}
                transaksi
            </p>

            <div>
                {{ $transaksis->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
