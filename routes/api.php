<?php

use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\Admin\DeanListerController as AdminDeanListerController;
use App\Http\Controllers\Api\Student\AuthController as StudentAuthController;
use App\Http\Controllers\Api\Student\DeanListerController as StudentDeanListerController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function (): void {
    Route::post('/register', [AdminAuthController::class, 'register']);
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/profile', [AdminAuthController::class, 'profile']);
        Route::get('/dean-listers', [AdminDeanListerController::class, 'index']);
        Route::post('/dean-listers', [AdminDeanListerController::class, 'store']);
        Route::get('/dean-listers/{deanLister}', [AdminDeanListerController::class, 'show']);
        Route::put('/dean-listers/{deanLister}', [AdminDeanListerController::class, 'update']);
        Route::patch('/dean-listers/{deanLister}', [AdminDeanListerController::class, 'update']);
        Route::delete('/dean-listers/{deanLister}', [AdminDeanListerController::class, 'destroy']);
        Route::post('/dean-listers/{deanLister}/publish', [AdminDeanListerController::class, 'publish']);
    });
});

Route::prefix('student')->group(function (): void {
    Route::post('/register', [StudentAuthController::class, 'register']);
    Route::post('/login', [StudentAuthController::class, 'login']);
    Route::get('/dean-listers', [StudentDeanListerController::class, 'index']);
    Route::get('/dean-listers/latest', [StudentDeanListerController::class, 'latest']);
    Route::get('/dean-listers/department/{department}', [StudentDeanListerController::class, 'byDepartment']);
    Route::get('/dean-listers/{deanLister}', [StudentDeanListerController::class, 'show']);

    Route::middleware(['auth:sanctum', 'role:student'])->group(function (): void {
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::get('/profile', [StudentAuthController::class, 'profile']);
    });
});
