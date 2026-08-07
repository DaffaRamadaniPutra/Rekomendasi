<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk menangani proses autentikasi admin (login & logout).
 */
class LoginController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses percobaan login admin.
     */
    public function login(Request $request)
    {
        // Validasi input email dan password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.'
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        // Coba autentikasi dengan kredensial yang diberikan
        if (Auth::attempt($credentials)) {

            // Regenerasi session untuk mencegah session fixation attack
            $request->session()->regenerate();

            return redirect()
                ->route('dashboardadmin')
                ->with(
                    'success',
                    'Login berhasil'
                );
        }

        // Jika gagal, kembalikan ke form login dengan pesan error
        return back()
            ->withErrors([
                'email' => 'Email atau Password salah'
            ])
            ->withInput();
    }

    /**
     * Memproses logout admin dan menghapus session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidasi session dan regenerasi CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Logout berhasil'
            );
    }
}