<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\AdminLoginRequest;
use App\Http\Requests\Api\Admin\AdminRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(public AuthService $authService)
    {
    }

    public function register(AdminRegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated(), 'admin');
        $token = $this->authService->issueApiToken($user, 'admin-api-token');

        return response()->json([
            'success' => true,
            'message' => 'Admin registered successfully.',
            'token' => $token,
        ], 201);
    }

    public function login(AdminLoginRequest $request): JsonResponse
    {
        $user = $this->authService->login($request->validated(), 'admin');
        $token = $this->authService->issueApiToken($user, 'admin-api-token');

        return response()->json([
            'success' => true,
            'message' => 'Admin login successful.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function profile(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Admin profile fetched successfully.',
            'data' => request()->user(),
        ]);
    }

    public function logout(): JsonResponse
    {
        request()->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin logged out successfully.',
        ]);
    }
}
