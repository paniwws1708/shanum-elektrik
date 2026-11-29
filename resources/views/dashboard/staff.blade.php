@extends('layouts.app')

@section('title', 'Dashboard Staff Barang — Shanum Elektrik')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Shanum Elektrik / Dashboard Staff Barang')

@section('content')
{{-- Page Header --}}
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight" style="color:#162447;">Dashboard Staff Barang</h1>
    <p class="mt-1 text-sm" style="color:#5a7398;">
        Kondisi stok barang &middot; {{ now()->translatedFormat('l, d F Y') }}
    </p>
</div>

{{-- Stats Cards (3 kolom) --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

    <div class="bg-white rounded-2xl p-5" style="border:1px solid #EDE5D4;">
        <p class="text-xs font-medium" style="color:#5a7398;">Jenis barang</p>
        <p class="mt-2 text-2xl sm:text-3xl font-bold tabular-nums" style="color:#162447;">{{ $stats['total_produk'] }}</p>
        <p class="mt-1.5 text-xs" style="color:#8a9bb5;">dalam {{ $stats['total_kategori'] }} kategori</p>
    </div>

    <div class="bg-white rounded-2xl p-5" style="border:1px solid #EDE5D4;">
        <p class="text-xs font-medium" style="color:#5a7398;">Stok menipis</p>
        <p class="mt-2 text-2xl sm:text-3xl font-bold tabular-nums" style="color:#b91c1c;">{{ $stats['stok_menipis'] }} barang</p>
        <p class="mt-1.5 text-xs" style="color:#8a9bb5;">perlu diperhatikan</p>
    </div>

    <div class="bg-white rounded-2xl p-5" style="border:1px solid #EDE5D4;">
        <p class="text-xs font-medium" style="color:#5a7398;">Stok habis</p>
        <p class="mt-2 text-2xl sm:text-3xl font-bold tabular-nums" style="color:#b91c1c;">{{ $stats['stok_habis'] }} barang</p>
        <p class="mt-1.5 text-xs" style="color:#8a9bb5;">stok sama dengan nol</p>
    </div>

</div>

{{-- Barang yang perlu perhatian --}}
<div class="bg-white rounded-2xl p-5" style="border:1px solid #EDE5D4;">
    <h2 class="text-base font-semibold mb-3" style="color:#162447;">Barang yang perlu perhatian</h2>

    {{-- Legenda indikator --}}
    <div class="flex flex-wrap gap-2 mb-4 text-xs font-medium">
        <span class="px-2.5 py-1 rounded-full" style="background-color:#fee2e2; color:#991b1b;">
            Merah: 5 atau kurang
        </span>
        <span class="px-2.5 py-1 rounded-full" style="background-color:#fef3c7; color:#92400e;">
            Kuning: 6 sampai 20
        </span>
        <span class="px-2.5 py-1 rounded-full" style="background-color:#dcfce7; color:#166534;">
            Hijau: lebih dari 20
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs" style="color:#8a9bb5; border-bottom:1px solid #EDE5D4;">
                    <th class="pb-2.5 font-medium">Barang</th>
                    <th class="pb-2.5 font-medium">Kategori</th>
                    <th class="pb-2.5 font-medium text-center">Stok</th>
                    <th class="pb-2.5 font-medium text-center">Indikator</th>
                </tr>
            </thead>
            <tbody class="divide-y" style="border-color:#F7F1E5;">
                @forelse($barangPerhatian as $barang)
                    @php($stok = (int) $barang->stok)
                    <tr>
                        <td class="py-3 pr-3 font-semibold" style="color:#162447;">{{ $barang->nama_barang }}</td>
                        <td class="py-3 pr-3" style="color:#5a7398;">{{ $barang->kategori->nama ?? '-' }}</td>
                        <td class="py-3 px-2 text-center font-bold tabular-nums" style="color:#162447;">{{ $stok }}</td>
                        <td class="py-3 px-2 text-center">
                            @if($stok <= 0)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color:#fee2e2; color:#991b1b;">Habis</span>
                            @elseif($stok <= 5)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color:#fee2e2; color:#991b1b;">Menipis</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color:#fef3c7; color:#92400e;">Sedang</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-sm" style="color:#8a9bb5;">
                            Semua stok barang dalam kondisi aman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
