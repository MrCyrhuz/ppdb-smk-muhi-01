<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Satu pintu login untuk semua akun.
     *
     * Tidak ada lagi halaman login khusus panitia SPMB. Siapa pun masuk
     * lewat /login, lalu diarahkan ke panel sesuai perannya:
     *
     *   admin_utama -> /admin       (isi situs sekolah)
     *   admin_spmb  -> /panel-spmb  (penerimaan murid baru)
     *   peserta     -> /dashboard   (status pendaftaran)
     *
     * Pemisahan panel TETAP berlaku: admin SPMB tidak bisa membuka /admin
     * dan sebaliknya. Yang menyatu hanya halaman masuknya.
     */
    public function showLogin()
    {
        return view('auth.login', [
            'judul'  => 'Masuk',
            'aksi'   => route('login.store'),
            'daftar' => true,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Peran yang tidak dikenal tidak boleh dibiarkan masuk.
        if (! $user->canAccessPanelUtama() && ! $user->canAccessPanelSpmb() && ! $user->isPeserta()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun ini tidak memiliki akses. Hubungi admin sekolah.'])
                ->onlyInput('email');
        }

        // Tujuan mengikuti peran, bukan halaman yang terakhir dibuka.
        return redirect()->intended(route($user->panelHome()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
