<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan semua user (khusus admin).
     */
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }

        $users = User::all();
        return view('admin.users.index', ['users' => $users]);
    }

    /**
     * Form tambah user baru (khusus admin).
     */
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }

        return view('admin.users.create');
    }

    /**
     * Simpan user baru (khusus admin).
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('users.index')->with('success', 'User baru berhasil dibuat!');
    }

    /**
     * Lihat profil user (semua user bisa lihat).
     */
    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    /**
     * Form edit user (hanya pemilik akun).
     */
    public function edit(User $user)
    {
        if (Auth::id() !== $user->id) {
            abort(403, 'Kamu hanya bisa edit akunmu sendiri.');
        }

        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update data user (hanya pemilik akun).
     */
    public function update(Request $request, User $user)
    {
        if (Auth::id() !== $user->id) {
            abort(403, 'Kamu hanya bisa update akunmu sendiri.');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('users.show', $user->id)->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Hapus user.
     * Admin bisa hapus siapa saja, user hanya bisa hapus akun sendiri.
     */
    public function destroy(User $user)
    {
        // Hanya admin atau pemilik akun yang bisa hapus
        if (Auth::user()->role !== 'admin' && Auth::id() !== $user->id) {
            abort(403, 'Tidak diizinkan hapus akun ini.');
        }

        // Kalau user hapus dirinya sendiri
        if (Auth::id() === $user->id) {
            $user->delete();
            Auth::logout();
            return redirect('/')->with('success', 'Akunmu berhasil dihapus.');
        }

        // Kalau admin yang hapus user lain
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }
}
