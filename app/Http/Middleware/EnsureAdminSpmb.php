<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi panel SPMB /panel-spmb hanya untuk peran "admin_spmb".
 *
 * Admin Utama TIDAK boleh masuk ke sini. Pintu loginnya juga berbeda
 * (spmb.login), jadi ini lapis pengaman kedua.
 */
class EnsureAdminSpmb
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            // Tamu diarahkan ke satu-satunya halaman login.
            return redirect()->guest(route('login'));
        }

        if (! $user->canAccessPanelSpmb()) {
            if ($request->expectsJson()) {
                abort(403, 'Panel ini hanya untuk Admin SPMB.');
            }

            // Admin Utama yang nyasar -> kembalikan ke panelnya sendiri.
            if ($user->canAccessPanelUtama()) {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('error', 'Akun Admin Utama tidak dapat membuka panel SPMB.');
            }

            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun Anda tidak memiliki akses ke panel SPMB.');
        }

        return $next($request);
    }
}
