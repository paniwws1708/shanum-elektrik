@php
    $isEdit = isset($user);
@endphp

<div class="space-y-5">
    {{-- Nama --}}
    <div>
        <label for="name" class="block text-sm font-medium mb-1.5" style="color:#162447;">Nama Lengkap</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $user->name ?? '') }}"
               required
               placeholder="Masukkan nama lengkap"
               class="block w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]
                      {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-medium mb-1.5" style="color:#162447;">Alamat Email</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $user->email ?? '') }}"
               required
               placeholder="contoh@toko.com"
               class="block w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]
                      {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Role --}}
    <div>
        <label for="role" class="block text-sm font-medium mb-1.5" style="color:#162447;">Role Pengguna</label>
        <select name="role" id="role" required
                class="block w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]
                       {{ $errors->has('role') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff_barang" {{ old('role', $user->role ?? '') === 'staff_barang' ? 'selected' : '' }}>Staff Barang</option>
            <option value="kasir" {{ old('role', $user->role ?? 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
        </select>
        @error('role')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="password" class="block text-sm font-medium mb-1.5" style="color:#162447;">
                Password {{ $isEdit ? '(Opsional)' : '' }}
            </label>
            <input type="password" name="password" id="password"
                   {{ $isEdit ? '' : 'required' }}
                   placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
                   class="block w-full px-4 py-2.5 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]
                          {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1.5" style="color:#162447;">
                Konfirmasi Password
            </label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   {{ $isEdit ? '' : 'required' }}
                   placeholder="Ulangi password"
                   class="block w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#162447]">
        </div>
    </div>

    {{-- Status Aktif --}}
    <div>
        <label class="block text-sm font-medium mb-1.5" style="color:#162447;">Status Akun</label>
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $isEdit ? $user->is_active : true) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-gray-300" style="accent-color:#162447;">
            <span class="text-sm" style="color:#162447;">Akun aktif (dapat login ke sistem)</span>
        </label>
        @error('is_active')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
