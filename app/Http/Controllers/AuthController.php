<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Pintu login bersama.
     *
     * Satu halaman, tetapi peran ditentukan oleh akunnya:
     *   admin_utama -> /admin
     *   admin_spmb  -> /panel-spmb
     *   peserta     -> /dashboard
     */
    public function showLogin()
    {
        return view('auth.login', [
            'judul'    => 'Masuk',
            'aksi'     => route('login'),
            'panel'    => 'umum',
            'daftar'   => true,
        ]);
    }

    public function login(Request $request)
    {
        return $this->prosesLogin($request, null);
    }

    /* ------------------------------------------------------------------ */
    /* Pintu khusus panel SPMB                                             */
    /* ------------------------------------------------------------------ */

    public function showLoginSpmb()
    {
        return view('auth.login', [
            'judul'  => 'Masuk Admin SPMB',
            'aksi'   => route('spmb.login.attempt'),
            'panel'  => 'spmb',
            'daftar' => false,
        ]);
    }

    public function loginSpmb(Request $request)
    {
        return $this->prosesLogin($request, User::ROLE_ADMIN_SPMB);
    }

    /* ------------------------------------------------------------------ */
    /* Logika bersama                                                     */
    /* ------------------------------------------------------------------ */

    /**
     * @param  string|null  $wajibPeran  Bila diisi, akun dengan peran lain ditolak.
     */
    private function prosesLogin(Request $request, ?string $wajibPeran)
    {
        // Pintu kembali bila gagal. Memakai `back()` saja rapuh: bila browser
        // tidak mengirim Referer, pengguna dilempar ke beranda dan pesan galat
        // tidak terlihat.
        $pintuGagal = $wajibPeran === User::ROLE_ADMIN_SPMB
            ? route('spmb.login')
            : route('login');

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect($pintuGagal)
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        // Pintu SPMB hanya menerima admin_spmb. Akun lain ditolak DAN langsung
        // dikeluarkan, supaya tidak ada sesi setengah jadi.
        if ($wajibPeran !== null && $user->role !== $wajibPeran) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect($pintuGagal)
                ->withErrors([
                    'email' => 'Akun ini bukan Admin SPMB. Gunakan halaman login utama.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route($user->panelHome()));
    }

    public function logout(Request $request)
    {
        $peran = $request->user()?->role;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Admin SPMB kembali ke pintunya sendiri, bukan ke login umum.
        if ($peran === User::ROLE_ADMIN_SPMB) {
            return redirect()->route('spmb.login');
        }

        return redirect()->route('home');
    }
}
