<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penjaga lama yang menerima SEMUA peran panel.
 *
 * Dipakai pada rute yang boleh dibuka admin mana pun (mis. halaman profil,
 * unggah gambar). Untuk panel spesifik, gunakan admin.utama / admin.spmb.
 */
class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->canAccessPanel()) {
            abort(403, 'Anda tidak memiliki akses ke panel ini.');
        }

        return $next($request);
    }
}
