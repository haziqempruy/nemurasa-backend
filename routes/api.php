<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute API NemuRasa (Mode Terbuka untuk Kebutuhan Prototipe & Demo)
|
*/

// ==================== RUTE AUTENTIKASI ====================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/google-login', [AuthController::class, 'googleLogin']); // Tetap ada agar login Google aman

// ==================== RUTE FITUR (TERBUKA) ====================
// Tempat Kuliner
Route::get('/places', [PlaceController::class, 'index']);

// CRUD Ulasan
Route::post('/reviews', [ReviewController::class, 'store']);
Route::get('/reviews/user/{user_id}', [ReviewController::class, 'indexUser']);
Route::put('/reviews/{id}', [ReviewController::class, 'update']);
Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

// Manajemen Profil Pengguna
Route::get('/users/{id}', [UserController::class, 'show']);
Route::post('/users/{id}/avatar', [UserController::class, 'uploadAvatar']);
Route::delete('/users/{id}/avatar', [UserController::class, 'deleteAvatar']);

// Bawaan default Laravel Sanctum
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});