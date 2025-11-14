<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PPID\PPIDController;  // ← TAMBAHKAN SUBFOLDER PPID


// ========================================
// PUBLIC ROUTES
// ========================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ========================================
// PROTECTED ROUTES (Perlu Authentication)
// ========================================
// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('/resend-verification', [AuthController::class, 'resendVerificationCode']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // PPID routes
    Route::get('/ppid', [PPIDController::class, 'index']);
    Route::post('/ppid', [PPIDController::class, 'store']);
    
    // PPID routes - dengan namespace lengkap termasuk subfolder
    Route::get('/ppid', [PPIDController::class, 'index']);
    Route::get('/ppid/{id}', [PPIDController::class, 'show']);
    Route::post('/ppid', [PPIDController::class, 'store']);
    Route::put('/ppid/{id}', [PPIDController::class, 'update']);
    Route::patch('/ppid/{id}', [PPIDController::class, 'update']);
    Route::delete('/ppid/{id}', [PPIDController::class, 'destroy']);
});
