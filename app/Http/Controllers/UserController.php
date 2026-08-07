<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Controller untuk mengelola data master User/Admin di panel admin.
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user terdaftar.
     */
    public function index()
    {
        $users = User::latest()->get();

        return view(
            'user.index',
            compact('users')
        );
    }

    /**
     * Menampilkan form tambah user baru.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Menyimpan data user baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data input user
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        // Hash password sebelum disimpan
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(
                $request->password
            )
        ]);

        return redirect()
            ->route('user.index')
            ->with(
                'success',
                'User berhasil ditambahkan'
            );
    }

    /**
     * Menampilkan form edit user berdasarkan ID.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view(
            'user.edit',
            compact('user')
        );
    }

    /**
     * Memperbarui data user di database.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validasi input edit user
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        // Update password hanya jika kolom password terisi
        if ($request->filled('password')) {

            $data['password'] = Hash::make(
                $request->password
            );
        }

        $user->update($data);

        return redirect()
            ->route('user.index')
            ->with(
                'success',
                'User berhasil diperbarui'
            );
    }

    /**
     * Menghapus user dari database.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()
            ->route('user.index')
            ->with(
                'success',
                'User berhasil dihapus'
            );
    }
}