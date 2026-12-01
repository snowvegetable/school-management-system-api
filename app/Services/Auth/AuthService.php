<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{

    public function __construct(
        private readonly JwtService $jwtService
    ) {}

    public function login(string $email, string $password)
    {
        $user = User::where('email', $email)->first();

        if (
            !$user ||
            !Hash::check($password, $user->password)
        ) {
            return null;
        }

        $token = $this->jwtService->generate($user);

        return [
            'token' => $token,
            'roles' => $user->roles->first()
        ];
    }

    public function isLogin(string $token): bool
    {
        $user = $this->jwtService->authenticate($token);

        return  !is_null($user);
    }
}
