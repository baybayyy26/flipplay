<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class RoleMiddleware
{
    /// [MODUL 5 - MIDDLEWARE] penjaga route berdasarkan role, dipakai sebagai role:creator di routes/api.php
    public function handle(Request $request, Closure $next, string ...$roles): Response // role:creator -> $roles = ["creator"]
    {
        $user = auth('api')->user();

        // tidak ada user dari token -> 401 (belum login)
        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated. Silakan login dan kirim Bearer Token.',
            ], 401);
        }

        // sudah login tetapi role tidak cocok -> 403 (tidak berhak)
        if (! $user->hasRole(...$roles)) {
            return response()->json([
                'message' => 'Akses ditolak. Fitur ini hanya untuk role: ' . implode(', ', $roles),
            ], 403);
        }

        return $next($request); // role cocok -> request diteruskan ke controller
    }
}
