<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\OrderController;

// PUBLIC ROUTE: Login is public
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED ROUTES: Only logged-in people with a token can go here
Route::middleware('auth:sanctum')->group(function () {
    // User Management
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // Matches your React axios.delete URL
    // In routes/api.php
    Route::delete('/orders/{id}', [App\Http\Controllers\Api\OrderController::class, 'destroy'])->middleware('auth:sanctum');
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::put('/users/{id}', [UserController::class, 'update'])->middleware('auth:sanctum');
});