<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']); ///A_L1 
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);

// Custom action My Vibe List (di luar CRUD, mengubah relasi Media <-> User)
Route::get('/users/{user}/vibe-list', [UserController::class, 'vibeList']);
Route::post('/users/{user}/vibe-list', [UserController::class, 'addToVibeList']); ///E_L1 ATTACH
Route::delete('/users/{user}/vibe-list/{media}', [UserController::class, 'removeFromVibeList']); ///E_L1 DETACH
