<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi panel utama /admin hanya untuk peran "admin_utama".
 *
 * Admin SPMB TIDAK boleh masuk ke sini walau sudah login. Ia diarahkan ke
 * panel SPMB, bukan diberi 403, supaya tidak terasa seperti kesalahan.
 */
class EnsureAdminUtama
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->canAccessPanelUtama()) {
            if ($request->expectsJson()) {
                abort(403, 'Panel ini hanya untuk Admin Utama.');
            }

            // Peserta / peran lain: kembalikan ke dashboard peserta.
            if (! $user->canAccessPanelSpmb()) {
                return redirect()
                    ->route($user->panelHome())
                    ->with('error', 'Akun Anda tidak memiliki akses ke panel ini.');
            }

            // Admin SPMB yang nyasar -> kembalikan ke panelnya sendiri.
            return redirect()
                ->route('spmb.dashboard')
                ->with('error', 'Akun SPMB tidak dapat membuka panel utama.');
        }

        return $next($request);
    }
}
