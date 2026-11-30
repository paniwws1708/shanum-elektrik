<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua akun pengguna.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status') === 'aktif');
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Tampilkan form tambah pengguna baru.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Simpan pengguna baru ke database.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'], // Auto-hashed via model cast
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::catat('Pengguna', 'create', "Menambahkan pengguna baru: {$user->name} ({$user->role})", Auth::id());

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil ditambahkan.");
    }

    /**
     * Tampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Perbarui data, role, password (opsional), dan status pengguna.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        $isSelf = $user->id === Auth::id();
        $newActive = $request->boolean('is_active', true);

        if ($isSelf && ! $newActive) {
            return back()->withErrors([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ])->withInput();
        }

        if ($isSelf && $data['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah role akun Anda sendiri.',
            ])->withInput();
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $newActive,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password']; // Auto-hashed via model cast
        }

        $user->update($payload);

        ActivityLog::catat('Pengguna', 'update', "Memperbarui akun pengguna: {$user->name} ({$user->role})", Auth::id());

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    /**
     * Aktifkan atau nonaktifkan akun pengguna.
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::catat('Pengguna', 'toggle_status', "Akun {$user->name} {$statusLabel}", Auth::id());

        return back()->with('success', "Akun {$user->name} berhasil {$statusLabel}.");
    }
}
