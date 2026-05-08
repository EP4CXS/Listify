<?php

use App\Http\Controllers\Student\AuthController;
use App\Http\Controllers\Student\DeanListerBrowseController;
use Illuminate\Support\Facades\Route;

Route::prefix('student')->name('student.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    });

    Route::middleware(['auth', 'role:student'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/feed', [DeanListerBrowseController::class, 'index'])->name('feed');
        Route::get('/latest', [DeanListerBrowseController::class, 'latest'])->name('latest');
        Route::get('/dean-listers/{deanLister}', [DeanListerBrowseController::class, 'show'])->name('dean-listers.show');
    });
});
