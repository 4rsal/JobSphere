<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\JobApiController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/jobs', [JobApiController::class, 'index']);
Route::get('/jobs/{job}', [JobApiController::class, 'show']);

// Protected routes (token required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    Route::post('/jobs', [JobApiController::class, 'store']);
    Route::put('/jobs/{job}', [JobApiController::class, 'update']);
    Route::delete('/jobs/{job}', [JobApiController::class, 'destroy']);
    Route::get('/my-jobs', [JobApiController::class, 'myJobs']);
});
