<?php
/// UAP: Tambahan 3 route kuis, semuanya di dalam auth:api (cari komentar [UAP])
/// Teknis 3 (user ID dari user login), Teknis 4 (semua operasi kuis lewat API), tanpa login -> 401

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudioMediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/// [MODUL 4 - ROUTING] Semua route di file ini otomatis berawalan /api (contoh: /api/media)

/// [MODUL 5 - JWT] PUBLIC ROUTE: register & login bisa diakses tanpa token
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

/// [MODUL 4 - ROUTING] PUBLIC ROUTE: katalog & profil user boleh dilihat siapa saja (tamu juga)
Route::apiResource('media', MediaController::class)->only(['index', 'show'])->parameters(['media' => 'media']); // GET /media & GET /media/{id}
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/vibe-list', [UserController::class, 'vibeList']);

/// [MODUL 5 - MIDDLEWARE] PROTECTED ROUTE: wajib header Authorization: Bearer <token>, tanpa token -> 401
Route::middleware('auth:api')->group(function () {  // ⭐ POIN 2-2 semua route kuis di dalam auth:api (tanpa token -> 401)

    /// [MODUL 5 - JWT] logout (token di-blacklist) & profil pemilik token
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    /// [MODUL 4 - RELASI] tambah (attach) & hapus (detach) media di Vibe List lewat tabel pivot media_user
    Route::post('/users/{user}/vibe-list', [UserController::class, 'addToVibeList']);
    Route::delete('/users/{user}/vibe-list/{media}', [UserController::class, 'removeFromVibeList']);

    /// [UAP - KUIS] ambil soal, jawab soal, lihat skor. Semua wajib login (user_id dari token)
    Route::post('/quiz/questions', [QuizController::class, 'store']);  // ⭐ POIN 2-2 route kuis: ambil soal / jawab / skor
    Route::post('/quiz/questions/{quizQuestion}/answer', [QuizController::class, 'answer']);
    Route::get('/quiz/score', [QuizController::class, 'score']);

    /// [MODUL 5 - ROLE] Creator Studio: lapis kedua middleware role:creator, role user -> 403
    /// apiResource membuat 5 route CRUD: GET/POST /studio/media, GET/PATCH/DELETE /studio/media/{media}
    Route::middleware('role:creator')->prefix('studio')->name('studio.')->group(function () {
        Route::apiResource('media', StudioMediaController::class)->parameters(['media' => 'media']);
    });
});
