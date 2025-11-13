<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PPID\CreateController;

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

// PPID Routes
Route::post('/ppid', [CreateController::class, 'store']); // Create new PPID data
Route::get('/ppid', [CreateController::class, 'index']); // Get all PPID data
Route::get('/ppid/{id}', [CreateController::class, 'show']); // Get single PPID data by ID
Route::put('/ppid/{id}', [CreateController::class, 'update']); // Update existing PPID data     
