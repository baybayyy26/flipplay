<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StudioMediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| [MODUL 5] Peta route FlipPlay
|--------------------------------------------------------------------------
| PUBLIC    : boleh diakses tanpa token
| PROTECTED : wajib Bearer Token (middleware auth:api)        -> tanpa token 401
| CREATOR   : wajib token + role creator (auth:api + role)     -> role user 403
*/

// ===================== PUBLIC ROUTE =====================

/// [MODUL 5 - JWT] daftar & login tidak butuh token (justru untuk MENDAPATKAN token) line 21 - 22
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Katalog & profil boleh dilihat siapa saja (hanya baca)
Route::apiResource('media', MediaController::class)->only(['index', 'show'])->parameters(['media' => 'media']); ///A_L1 
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/vibe-list', [UserController::class, 'vibeList']);

// ===================== PROTECTED ROUTE =====================

/// [MODUL 5 - MIDDLEWARE] semua route di dalam group ini wajib token JWT valid line 33
Route::middleware('auth:api')->group(function () {

    /// [MODUL 5 - JWT] endpoint wajib: logout & me line 36 - 37
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Custom action My Vibe List (role user & creator boleh, tapi hanya vibe list sendiri)
    Route::post('/users/{user}/vibe-list', [UserController::class, 'addToVibeList']); ///E_L1 ATTACH
    Route::delete('/users/{user}/vibe-list/{media}', [UserController::class, 'removeFromVibeList']); ///E_L1 DETACH

    // ===================== CREATOR STUDIO (role creator saja) =====================

    /// [MODUL 5 - ROLE] middleware role:creator -> role user ditolak 403 line 46 - 48
    Route::middleware('role:creator')->prefix('studio')->name('studio.')->group(function () {
        Route::apiResource('media', StudioMediaController::class)->parameters(['media' => 'media']);
    });
});
