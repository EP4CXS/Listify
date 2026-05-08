<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use App\Http\Requests\Admin\AdminRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(public AuthService $authService) {}

    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(AdminLoginRequest $request): RedirectResponse
    {
        $this->authService->login($request->validated(), 'admin');
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function showRegister(): View
    {
        return view('admin.auth.register');
    }

    public function register(AdminRegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->register($request->validated(), 'admin');
        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/get-started');
    }
}
