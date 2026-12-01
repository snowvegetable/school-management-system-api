<?php

namespace App\Services\Auth;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private string $secret;
    private int $ttl;

    public function __construct()
    {
        $this->secret = config('app.jwt.secret');
        $this->ttl = config('app.jwt.ttl');
    }

    public function generate(User $user): string
    {
        $now = time();

        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id,
            'iat' => $now,
            'exp' => $now + $this->ttl
        ];

        $token = JWT::encode($payload, $this->secret, 'HS256');

        return $token;
    }

    public function authenticate(string $token): ?User
    {
        try {
            $decode = JWT::decode(
                $token,
                new Key($this->secret, 'HS256')
            );

            return User::with('roles')->find($decode->sub);
        } catch (\Throwable $th) {
            return null;
        }
    }

    public function getRemainingTime(string $token): ?int
    {
        try {
            $decode = JWT::decode(
                $token,
                new Key($this->secret, 'HS256')
            );

            return $decode->exp - time();
        } catch (\Throwable $th) {
            return null;
        }
    }
}
