<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Student\StudentLoginRequest;
use App\Http\Requests\Api\Student\StudentRegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(public AuthService $authService)
    {
    }

    public function register(StudentRegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated(), 'student');
        $token = $this->authService->issueApiToken($user, 'student-api-token');

        return response()->json([
            'success' => true,
            'message' => 'Student registered successfully.',
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    public function login(StudentLoginRequest $request): JsonResponse
    {
        $user = $this->authService->login($request->validated(), 'student');
        $token = $this->authService->issueApiToken($user, 'student-api-token');

        return response()->json([
            'success' => true,
            'message' => 'Student login successful.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function profile(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Student profile fetched successfully.',
            'data' => request()->user(),
        ]);
    }

    public function logout(): JsonResponse
    {
        request()->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student logged out successfully.',
        ]);
    }
}
