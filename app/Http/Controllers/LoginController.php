<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        // Kalau sudah login, arahkan langsung ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('home.login');
    }

    // Proses login
    public function actionLogin(Request $request)
    {
        // ✅ Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // ✅ Coba login pakai Auth::attempt()
        if (Auth::attempt($credentials)) {
            // Regenerate session agar aman dari session fixation
            $request->session()->regenerate();

            return redirect()->intended('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        // ❌ Jika gagal login, perbarui token CSRF agar tidak expired di percobaan berikutnya
        $request->session()->regenerateToken();

        // Kembalikan ke halaman login dengan pesan error
        return back()->with('error', 'Email atau password salah.')
                     ->onlyInput('email');
    }

    // Logout user
    public function actionLogout(Request $request)
    {
        Auth::logout();

        // ✅ Hapus semua data session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }
}
