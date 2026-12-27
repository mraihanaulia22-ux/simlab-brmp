<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller untuk proses masuk (Login) dan keluar (Logout) petugas.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memeriksa email & kata sandi petugas.
     */
    public function login(Request $request): RedirectResponse
    {
        // Langkah 1: Validasi format email dan kata sandi wajib diisi.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Langkah 2: Cocokkan dengan data di tabel users (password otomatis diverifikasi dengan bcrypt).
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session ID untuk mencegah serangan Session Fixation.
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Langkah 3: Jika gagal, kembalikan ke halaman login dengan pesan error umum.
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
    }

    /**
     * Mengakhiri sesi login petugas dengan aman.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
