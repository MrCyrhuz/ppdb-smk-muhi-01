<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi panel /admin hanya untuk admin & panitia.
 * Peserta yang mencoba masuk diarahkan ke dashboard-nya sendiri.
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
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki akses ke panel admin.');
            }

            return redirect()
                ->route('dashboard')
                ->with('error', 'Akun Anda tidak memiliki akses ke panel admin.');
        }

        return $next($request);
    }
}
