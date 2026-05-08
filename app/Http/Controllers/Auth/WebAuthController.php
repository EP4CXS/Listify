<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\WebLoginRequest;
use App\Http\Requests\Auth\WebRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class WebAuthController extends Controller
{
    public function __construct(public AuthService $authService) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(WebLoginRequest $request): RedirectResponse
    {
        try {
            $user = $this->authService->loginAnyRole($request->validated());
            $request->session()->regenerate();

            return $this->redirectByRole($user->role);
        } catch (Throwable $e) {
            Log::error('Login error: '.$e->getMessage());

            return back()->with('error', 'Invalid credentials.');
        }
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(WebRegisterRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $user = $this->authService->register($validated, $validated['role']);
            Auth::login($user);
            $request->session()->regenerate();

            Log::info('User registered: '.$user->email.' Role: '.$user->role);

            return $this->redirectByRole($user->role);
        } catch (Throwable $e) {
            Log::error('Registration error: '.$e->getMessage());

            return back()->with('error', 'Registration failed. Please try again.');
        }
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        if ($role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Welcome Admin!');
        }

        return redirect('/student/feed')->with('success', 'Welcome Student!');
    }
}
