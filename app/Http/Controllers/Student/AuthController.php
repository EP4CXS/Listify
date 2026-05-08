<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StudentLoginRequest;
use App\Http\Requests\Student\StudentRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(public AuthService $authService) {}

    public function showLogin(): View
    {
        return view('student.auth.login');
    }

    public function login(StudentLoginRequest $request): RedirectResponse
    {
        $this->authService->login($request->validated(), 'student');
        $request->session()->regenerate();

        return redirect()->route('student.feed');
    }

    public function showRegister(): View
    {
        return view('student.auth.register');
    }

    public function register(StudentRegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->register($request->validated(), 'student');
        Auth::login($user);

        return redirect()->route('student.feed');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/get-started');
    }
}
