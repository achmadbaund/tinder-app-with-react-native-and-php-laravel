<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MatchingController;
use App\Http\Controllers\ProfileController;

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

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/upload-photo', [ProfileController::class, 'uploadPhoto']);
    Route::delete('/profile/photo/{photoId}', [ProfileController::class, 'deletePhoto']);
    
    // Matching routes
    Route::get('/matches/potential', [MatchingController::class, 'getPotentialMatches']);
    Route::post('/matches/swipe', [MatchingController::class, 'swipe']);
    Route::get('/matches', [MatchingController::class, 'getMatches']);
    Route::get('/matches/{matchId}/messages', [MatchingController::class, 'getMessages']);
    Route::post('/matches/{matchId}/messages', [MatchingController::class, 'sendMessage']);
    Route::put('/matches/{matchId}/messages/read', [MatchingController::class, 'markMessagesAsRead']);
    Route::get('/matches/unread-count', [MatchingController::class, 'getUnreadCount']);
});
