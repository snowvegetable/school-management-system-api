<?php

namespace App\Http\Middleware;

use App\Services\Auth\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthMiddleware
{
    public function __construct(
        private JwtService $jwtService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('access_token');

        if (!$token) {
            return response()->json([
                'message' => '尚未登入',
            ], 401);
        }

        $user = $this->jwtService->authenticate($token);

        if (!$user) {
            return response()->json([
                'message' => 'Token 無效或已過期',
            ], 401);
        }

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
