<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /// [MODUL 5 - MIDDLEWARE] daftarkan RoleMiddleware dengan nama alias "role" (dipakai sebagai role:creator)
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // API tidak punya halaman login, jadi tamu TIDAK di-redirect (cukup dibalas 401 JSON)
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : '/');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        /// [MODUL 4 - ERROR HANDLING]
        // Semua error di /api/* selalu dibalas JSON (walau lupa header Accept di Postman)
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );

        /// [MODUL 5 - MIDDLEWARE] tanpa token / token salah / token sudah logout -> 401 JSON
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated. Silakan login dan kirim Bearer Token.',
                ], 401);
            }
        });

        /// [MODUL 4 - ERROR HANDLING] 404 dengan pesan yang jelas, misalnya "Media dengan id 99 tidak ditemukan"
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $previous = $e->getPrevious();
            if ($previous instanceof ModelNotFoundException) {
                $model = class_basename($previous->getModel());
                $id    = implode(', ', $previous->getIds());

                return response()->json([
                    'message' => "{$model} dengan id {$id} tidak ditemukan",
                ], 404);
            }

            return response()->json(['message' => 'Endpoint tidak ditemukan'], 404);
        });
    })->create();
