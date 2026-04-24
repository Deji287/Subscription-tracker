<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\PermissionController;
use App\Http\Controllers\API\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::get('me', [AuthController::class, 'me']);
    });
});


// Category
Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('categories', CategoryController::class)->except(['create', 'edit']);
    Route::Post('create', [CategoryController::class, 'store']);
});

// Role and Permission
Route::middleware(['auth:api', 'role:admin,api'])->group(function () {
    Route::apiResource('roles', RoleController::class)->except(['create', 'edit']);
    Route::apiResource('permissions', PermissionController::class)->except(['create', 'edit']);
});
