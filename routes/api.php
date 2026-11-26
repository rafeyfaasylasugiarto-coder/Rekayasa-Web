<?php

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AdminAuthController::class, 'loginApi']);
Route::post('/register', [AdminAuthController::class, 'register']);

// User CRUD endpoints
Route::get('/user-list', [UserController::class, 'getData'])->name('list-users');
Route::apiResource('users', UserController::class);

// Authenticated routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logoutApi']);
});