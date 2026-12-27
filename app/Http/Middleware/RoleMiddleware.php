<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware penjaga hak akses berdasarkan role user.
 * Dipakai di routes/web.php dengan format: ->middleware('role:admin,analis')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Jika belum login atau role user tidak ada di daftar yang diizinkan, tampilkan error 403.
        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        // Jika role sesuai, izinkan permintaan masuk ke Controller.
        return $next($request);
    }
}
