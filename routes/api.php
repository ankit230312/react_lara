<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Product API resource
Route::apiResource('products', \App\Http\Controllers\ProductController::class);

Route::get('/test', function () {
    return response()->json([
        'message' => 'API working 🚀'
    ]);
});
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
