<?php

namespace App\Http\Middleware;

use App\Services\Auth\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

readonly class CookieUpdateMiddleware
{
    public function __construct(
        private JwtService $jwtService,
    )
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('access_token');

        if (!$token) {
            return $next($request);
        }

        $user = $this->jwtService->authenticate($token);

        if (!$user) {
            return $next($request);
        }

        $remainingTime = $this->jwtService->getRemainingTime($token);
        $updateTime = 300;

        if ($remainingTime <= $updateTime) {
            $newToken = $this->jwtService->generate($user);

            $request->attributes->set('access_token', $newToken);

            $response = $next($request);

            return $response->withCookie(
                cookie('access_token', $newToken)
            );
        }

        return $next($request);
    }
}
