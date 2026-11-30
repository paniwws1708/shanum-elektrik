@extends('layouts.app')

@section('title', 'Dashboard Kasir — Shanum Elektrik')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Shanum Elektrik / Dashboard Kasir')

@section('content')


{{-- Header halaman --}}
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold" style="color:#162447;">Dashboard Kasir</h2>
        <p class="text-sm mt-1" style="color:#8a9bb5;">Ringkasan penjualan hari ini</p>
    </div>
    <a href="{{ route('kasir.pos') }}"
       class="inline-flex items-center px-5 py-3 rounded-xl text-sm font-semibold shadow-sm"
       style="background-color:#162447; color:#F7F1E5;">
        Transaksi baru
    </a>
</div>


{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">

    <div class="bg-white rounded-2xl p-5 shadow-sm" style="border:1px solid #EDE5D4;">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background-color:#F7F1E5;">
                <svg class="w-6 h-6" fill="none" stroke="#162447" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background-color:#F7F1E5; color:#162447;">Hari Ini</span>
        </div>
        <p class="text-3xl font-bold" style="color:#162447;">{{ $stats['transaksi_hari_ini'] }}</p>
        <p class="text-xs mt-1" style="color:#8a9bb5;">Transaksi Hari Ini</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm" style="border:1px solid #EDE5D4;">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background-color:#ecfdf5;">
                <svg class="w-6 h-6" fill="none" stroke="#059669" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background-color:#ecfdf5; color:#059669;">Pendapatan</span>
        </div>
        <p class="text-3xl font-bold" style="color:#059669;">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</p>
        <p class="text-xs mt-1" style="color:#8a9bb5;">Total Pendapatan</p>
    </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm" style="border:1px solid #EDE5D4;">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background-color:#eff6ff;">
                <svg class="w-6 h-6" fill="none" stroke="#3b82f6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background-color:#eff6ff; color:#3b82f6;">Item</span>
        </div>
        <p class="text-3xl font-bold" style="color:#162447;">{{ $stats['item_terjual'] }}</p>
        <p class="text-xs mt-1" style="color:#8a9bb5;">Item Terjual</p>
    </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm" style="border:1px solid #EDE5D4;">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center" style="background-color:#fffbeb;">
                <svg class="w-6 h-6" fill="none" stroke="#d97706" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background-color:#fffbeb; color:#d97706;">Rata-rata</span>
        </div>
        <p class="text-3xl font-bold" style="color:#162447;">Rp {{ number_format($stats['rata_rata'], 0, ',', '.') }}</p>
        <p class="text-xs mt-1" style="color:#8a9bb5;">Rata-rata per Transaksi</p>
    </div>

</div>

{{-- Transaksi terbaru --}}
<div class="mt-6 bg-white rounded-2xl shadow-sm overflow-hidden" style="border:1px solid #EDE5D4;">
    <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid #EDE5D4;">
        <h3 class="text-base font-bold" style="color:#162447;">Transaksi Terbaru</h3>
        <a href="{{ route('kasir.riwayat') }}" class="text-sm font-semibold underline" style="color:#162447;">
            Lihat semua
        </a>
    </div>

    @forelse($transaksiTerbaru as $transaksi)
        <div class="px-6 py-4 flex items-center justify-between gap-4" style="border-bottom:1px solid #EDE5D4;">
            <div>
                <p class="text-sm font-semibold" style="color:#162447;">{{ $transaksi->no_invoice }}</p>
                <p class="text-xs mt-0.5" style="color:#8a9bb5;">
                    {{ $transaksi->created_at->format('d M, H.i') }} · {{ $transaksi->details->sum('jumlah') }} item
                </p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm font-bold" style="color:#162447;">
                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </span>
                <a href="{{ route('kasir.show', $transaksi) }}" class="text-sm font-semibold underline" style="color:#162447;">
                    Detail
                </a>
            </div>
        </div>
    @empty
        <div class="px-6 py-10 text-center">
            <p class="text-sm" style="color:#8a9bb5;">Belum ada transaksi.</p>
            <a href="{{ route('kasir.pos') }}" class="inline-block mt-3 text-sm font-semibold underline" style="color:#162447;">
                Mulai transaksi
            </a>
        </div>
    @endforelse
</div>

@endsection
