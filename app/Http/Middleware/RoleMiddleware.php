<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class RoleMiddleware
{
   
    public function handle(Request $request, Closure $next, string ...$roles): Response /// C4
    {
        $user = auth('api')->user();

        
        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated. Silakan login dan kirim Bearer Token.',
            ], 401);
        }

        
        if (! $user->hasRole(...$roles)) {
            return response()->json([
                'message' => 'Akses ditolak. Fitur ini hanya untuk role: ' . implode(', ', $roles),
            ], 403);
        }

        return $next($request); 
    }
}
