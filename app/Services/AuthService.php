<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * @param array{name: string, email: string, password: string} $payload
     */
    public function register(array $payload, string $role): User
    {
        return User::query()->create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => $payload['password'],
            'role' => $role,
        ]);
    }

    /**
     * @param array{email: string, password: string} $credentials
     */
    public function login(array $credentials, string $expectedRole): User
    {
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();
        if ($user->role !== $expectedRole) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'User role is not allowed for this login.',
            ]);
        }

        return $user;
    }

    /**
     * @param array{email: string, password: string} $credentials
     */
    public function loginAnyRole(array $credentials): User
    {
        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    public function issueApiToken(User $user, string $tokenName): string
    {
        if (! method_exists($user, 'createToken')) {
            throw ValidationException::withMessages([
                'token' => 'Sanctum is not installed yet. Please install laravel/sanctum first.',
            ]);
        }

        return $user->createToken($tokenName)->plainTextToken;
    }
}
