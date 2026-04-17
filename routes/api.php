<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * ========================================
 * API ROUTES (Optional)
 * ========================================
 *
 * Add your API endpoints here
 * These routes are authenticated with sanctum by default
 *
 * Example:
 *
 * Route::middleware('auth:sanctum')->group(function () {
 *     Route::get('/user', function (Request $request) {
 *         return $request->user();
 *     });
 *
 *     Route::apiResource('posts', PostController::class);
 * });
 */

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running',
        'timestamp' => now(),
    ]);
});
