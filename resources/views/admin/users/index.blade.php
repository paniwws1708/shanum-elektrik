@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Shanum Elektrik')
@section('page-title', 'Manajemen Pengguna')
@section('breadcrumb', 'Shanum Elektrik / Manajemen Pengguna')

@section('content')
@php
    $roleLabels = ['admin' => 'Admin', 'staff_barang' => 'Staff Barang', 'kasir' => 'Kasir'];
    $roleBadges = [
        'admin'        => 'background-color:#fee2e2; color:#991b1b;',
        'staff_barang' => 'background-color:#dcfce7; color:#166534;',
        'kasir'        => 'background-color:#dbeafe; color:#1e40af;',
    ];
@endphp

<div x-data="{ confirmModal: { open: false, action: '', name: '', email: '', isActive: true } }"
     @keydown.escape.window="confirmModal.open = false">

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight" style="color:#162447;">Manajemen Pengguna</h1>
        <p class="mt-1 text-sm" style="color:#5a7398;">Kelola akun, hak akses role, dan status aktif pengguna sistem.</p>
    </div>
    <a href="{{ route('admin.users.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition-colors"
       style="background-color:#162447; color:#F7F1E5;"
       onmouseover="this.style.backgroundColor='#1e3060';"
       onmouseout="this.style.backgroundColor='#162447';">
        <i data-lucide="user-plus" class="h-4 w-4"></i>
        Tambah Pengguna
    </a>
</div>

{{-- Filter & Search --}}
<div class="bg-white rounded-2xl p-4 mb-5" style="border:1px solid #EDE5D4;">
    <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <div class="sm:col-span-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau email..."
                   class="w-full px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]"
                   style="border-color:#EDE5D4;">
        </div>
        <div>
            <select name="role"
                    class="w-full px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]"
                    style="border-color:#EDE5D4;">
                <option value="">Semua Role</option>
                @foreach($roleLabels as $key => $label)
                    <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <select name="status"
                    class="w-full px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]"
                    style="border-color:#EDE5D4;">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 rounded-xl text-sm font-semibold shrink-0 cursor-pointer"
                    style="background-color:#162447; color:#F7F1E5;">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}"
                   class="px-3.5 py-2 rounded-xl text-sm font-medium border shrink-0 flex items-center"
                   style="border-color:#EDE5D4; color:#5a7398;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Pengguna --}}
<div class="bg-white rounded-2xl overflow-hidden shadow-sm" style="border:1px solid #EDE5D4;">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wider" style="background-color:#F7F1E5; color:#5a7398; border-bottom:1px solid #EDE5D4;">
                    <th class="px-5 py-3.5 font-semibold">Pengguna</th>
                    <th class="px-5 py-3.5 font-semibold">Email</th>
                    <th class="px-5 py-3.5 font-semibold">Role</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y" style="border-color:#F7F1E5;">
                @forelse($users as $item)
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-semibold" style="color:#162447;">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0"
                                     style="background-color:#F7F1E5; color:#162447;">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <span>
                                    {{ $item->name }}
                                    @if($item->id === auth()->id())
                                        <span class="ml-1 text-xs font-normal" style="color:#8a9bb5;">(Anda)</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5" style="color:#5a7398;">{{ $item->email }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                  style="{{ $roleBadges[$item->role] ?? '' }}">
                                {{ $roleLabels[$item->role] ?? ucfirst($item->role) }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($item->isActive())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                      style="background-color:#ecfdf5; color:#065f46;">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                      style="background-color:#fef2f2; color:#991b1b;">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $item) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors"
                                   style="border-color:#EDE5D4; color:#162447;"
                                   onmouseover="this.style.backgroundColor='#F7F1E5';"
                                   onmouseout="this.style.backgroundColor='';">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                    Edit
                                </a>

                                @if($item->id !== auth()->id())
                                    <button type="button"
                                            @click="confirmModal = {
                                                open: true,
                                                action: '{{ route('admin.users.toggle-status', $item) }}',
                                                name: @js($item->name),
                                                email: @js($item->email),
                                                isActive: {{ $item->isActive() ? 'true' : 'false' }}
                                            }"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition-colors"
                                            style="{{ $item->isActive() ? 'background-color:#fef2f2; color:#991b1b;' : 'background-color:#ecfdf5; color:#065f46;' }}">
                                        <i data-lucide="{{ $item->isActive() ? 'user-x' : 'user-check' }}" class="h-3.5 w-3.5"></i>
                                        {{ $item->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm" style="color:#8a9bb5;">
                            Tidak ada data pengguna yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="px-5 py-4" style="border-top:1px solid #EDE5D4;">
            {{ $users->links() }}
        </div>
    @endif
</div>

{{-- Custom Modal Konfirmasi Aktifkan / Nonaktifkan --}}
<div x-show="confirmModal.open"
     x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-[1px]"
     style="display:none;">
    <div @click.away="confirmModal.open = false"
         x-transition.scale.95
         class="w-full max-w-md bg-white rounded-2xl p-6 shadow-xl"
         style="border:1px solid #EDE5D4;">

        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0"
                 :style="confirmModal.isActive ? 'background-color:#fef2f2; color:#dc2626;' : 'background-color:#ecfdf5; color:#059669;'">
                <svg x-show="confirmModal.isActive" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                </svg>
                <svg x-show="!confirmModal.isActive" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <div class="flex-1 min-w-0">
                <h3 class="text-base font-bold" style="color:#162447;"
                    x-text="confirmModal.isActive ? 'Nonaktifkan Akun Pengguna?' : 'Aktifkan Kembali Akun?'"></h3>
                <p class="mt-1.5 text-sm leading-relaxed" style="color:#5a7398;">
                    <span x-show="confirmModal.isActive">
                        Akun <strong style="color:#162447;" x-text="confirmModal.name"></strong>
                        (<span x-text="confirmModal.email"></span>) tidak akan bisa login ke sistem sampai diaktifkan kembali.
                    </span>
                    <span x-show="!confirmModal.isActive" style="display:none;">
                        Akun <strong style="color:#162447;" x-text="confirmModal.name"></strong>
                        (<span x-text="confirmModal.email"></span>) akan diaktifkan kembali dan dapat login ke sistem.
                    </span>
                </p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button"
                    @click="confirmModal.open = false"
                    class="px-4 py-2 rounded-xl text-sm font-semibold border cursor-pointer transition-colors"
                    style="border-color:#EDE5D4; color:#5a7398;">
                Batal
            </button>

            <form method="POST" :action="confirmModal.action">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-white cursor-pointer shadow-sm transition-colors"
                        :style="confirmModal.isActive ? 'background-color:#dc2626;' : 'background-color:#059669;'"
                        x-text="confirmModal.isActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan'">
                </button>
            </form>
        </div>
    </div>
</div>

</div>
@endsection
