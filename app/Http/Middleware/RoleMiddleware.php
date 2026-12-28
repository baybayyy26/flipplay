<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// [MODUL 5 - MIDDLEWARE & ROLE]
// Middleware = "satpam" yang memeriksa request SEBELUM sampai ke Controller.
//   auth:api      -> satpam 1: punya token JWT yang valid?   (kalau tidak -> 401)
//   role:creator  -> satpam 2: role-nya boleh masuk?          (kalau tidak -> 403)
// Didaftarkan dengan nama alias "role" di bootstrap/app.php.

class RoleMiddleware
{
    /// [MODUL 5 - MIDDLEWARE] $roles = role yang diizinkan, contoh role:creator -> ['creator'] line 18 - 37
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        // Belum login / token tidak valid -> 401 Unauthorized
        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated. Silakan login dan kirim Bearer Token.',
            ], 401);
        }

        // Sudah login tapi role-nya tidak termasuk yang diizinkan -> 403 Forbidden
        if (! $user->hasRole(...$roles)) {
            return response()->json([
                'message' => 'Akses ditolak. Fitur ini hanya untuk role: ' . implode(', ', $roles),
            ], 403);
        }

        return $next($request); // lolos -> lanjut ke Controller
    }
}
