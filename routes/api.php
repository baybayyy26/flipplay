<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StudioMediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::post('/auth/register', [AuthController::class, 'register']); /// E1
Route::post('/auth/login', [AuthController::class, 'login']);


Route::apiResource('media', MediaController::class)->only(['index', 'show'])->parameters(['media' => 'media']); ///A_L1 
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/vibe-list', [UserController::class, 'vibeList']);


Route::middleware('auth:api')->group(function () { /// E2

    
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

   
    Route::post('/users/{user}/vibe-list', [UserController::class, 'addToVibeList']); ///E_L1 ATTACH
    Route::delete('/users/{user}/vibe-list/{media}', [UserController::class, 'removeFromVibeList']); ///E_L1 DETACH



    Route::middleware('role:creator')->prefix('studio')->name('studio.')->group(function () { /// C3 
        Route::apiResource('media', StudioMediaController::class)->parameters(['media' => 'media']); /// E1 
    });
});
