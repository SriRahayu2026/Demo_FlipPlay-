
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserMediaController;
use App\Http\Controllers\Api\AuthController;

// AUTENTIKASI
Route::prefix('auth')->group(function () {
    // Public
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected: membutuhkan JWT
    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// MEDIA: PUBLIK HANYA UNTUK MELIHAT
Route::apiResource('media', MediaController::class)
    ->only(['index', 'show']);

// MEDIA: KHUSUS CREATOR
Route::middleware(['auth:api', 'role:creator'])->group(function () {
    Route::apiResource('media', MediaController::class)
        ->only(['store', 'update', 'destroy']);
});

// KOLEKSI MEDIA: HARUS LOGIN
Route::middleware('auth:api')->group(function () {
    Route::get('/users/{user}/media', [UserMediaController::class, 'index']);
    Route::post('/users/{user}/media', [UserMediaController::class, 'store']);
    Route::delete('/users/{user}/media/{media}', [UserMediaController::class, 'destroy']);
});
