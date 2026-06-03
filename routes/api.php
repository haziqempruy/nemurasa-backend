<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/places', [PlaceController::class, 'index']);
Route::post('/reviews', [ReviewController::class, 'store']);
 
Route::get('/reviews/user/{user_id}', [ReviewController::class, 'indexUser']);
Route::put('/reviews/{id}', [ReviewController::class, 'update']);
Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

// Endpoint Manajemen Profil (sementara pakai ID langsung di URL)
Route::get('/users/{id}', [UserController::class, 'show']);
Route::post('/users/{id}/avatar', [UserController::class, 'uploadAvatar']);
Route::delete('/users/{id}/avatar', [UserController::class, 'deleteAvatar']);
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
    
});
