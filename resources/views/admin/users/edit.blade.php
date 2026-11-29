@extends('layouts.app')

@section('title', 'Edit Pengguna — Shanum Elektrik')
@section('page-title', 'Edit Pengguna')
@section('breadcrumb', 'Shanum Elektrik / Manajemen Pengguna / Edit')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold" style="color:#162447;">Edit Pengguna</h1>
            <p class="mt-1 text-sm" style="color:#5a7398;">Perbarui informasi, role, atau status akun {{ $user->name }}.</p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium border"
           style="border-color:#EDE5D4; color:#162447; background-color:#ffffff;">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm" style="border:1px solid #EDE5D4;">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])

            <div class="mt-6 pt-5 flex justify-end gap-3" style="border-top:1px solid #EDE5D4;">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2.5 rounded-xl text-sm font-semibold border"
                   style="border-color:#EDE5D4; color:#5a7398;">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold cursor-pointer shadow-sm"
                        style="background-color:#162447; color:#F7F1E5;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
