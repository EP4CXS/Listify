<?php

use App\Http\Controllers\Auth\WebAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\HomeController;

Route::get('/', function () {
    return view('landing');
})->name('home');

Route::get('/student-home', HomeController::class)->name('student.home');

Route::middleware('guest')->group(function (): void {
    Route::get('/get-started', [WebAuthController::class, 'showLogin'])->name('get-started');
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->name('register.store');
});
