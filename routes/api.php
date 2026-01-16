<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserAuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfilController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\PengajuanController; // Add this

// Public routes
Route::post('/login', [UserAuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout']);
    Route::get('/user', [UserAuthController::class, 'getUser']);
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);

    // Profile routes
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfilController::class, 'getProfile']);
        Route::get('/check', [ProfilController::class, 'checkProfile']);
        Route::post('/store', [ProfilController::class, 'store']);
        Route::put('/update/{id}', [ProfilController::class, 'update']);
        Route::post('/upload-image', [ProfilController::class, 'uploadImage']);
    });

    // Attendance routes
    Route::get('/attendance', [AttendanceController::class, 'indexApi']);
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkInApi']);
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOutApi']);

    Route::prefix('pengajuan')->group(function () {
        Route::get('/', [PengajuanController::class, 'indexApi']);
        Route::post('/store', [PengajuanController::class, 'storeApi']);
        Route::delete('/destroy/{id}', [PengajuanController::class, 'destroyApi']);
    });
});