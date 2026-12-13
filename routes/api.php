<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\AdminController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Apply 'web' middleware to all these routes so they share the session
Route::middleware('web')->group(function () {
    
    // Auth Routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('update-profile', [AuthController::class, 'updateProfile']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
    });

    // Request Routes
    Route::prefix('requests')->group(function () {
        Route::post('create', [RequestController::class, 'create']);
        Route::get('my-requests', [RequestController::class, 'myRequests']);
        Route::get('all', [RequestController::class, 'all']);
        Route::post('update-status', [RequestController::class, 'updateStatus']);
        Route::get('stats', [RequestController::class, 'stats']);
        Route::get('volunteer-stats', [RequestController::class, 'volunteerStats']);
        Route::get('volunteer-history', [RequestController::class, 'volunteerHistory']);
    });

    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('pending', [AdminController::class, 'pending']);
        Route::get('all_requests', [AdminController::class, 'allRequests']);
        Route::post('verify', [AdminController::class, 'verify']);
        Route::post('reject', [AdminController::class, 'reject']);
        Route::post('set_urgent', [AdminController::class, 'setUrgent']);
        Route::post('delete', [AdminController::class, 'delete']);
        Route::get('stats', [AdminController::class, 'stats']);
    });

});
