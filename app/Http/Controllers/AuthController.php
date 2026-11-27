<?php

namespace App\Http\Controllers;

use App\Services\Auth\AuthService;
use App\Http\Requests\LoginFormRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(LoginFormRequest $request)
    {
        $credentials = $request->validated();

        $data = $this->authService->login($credentials['email'], $credentials['password']);

        $token = $data['token'];
        $roles = $data['roles'];


        if (!$token) {
            return response()->json([
                'message' => '帳號或密碼錯誤'
            ], 401);
        }

        return response()->json([
            'message' => '登入成功',
            'roles' => $roles
        ])->cookie(
            'access_token',
            $token,
            60,
            '/',
            null,
            app()->environment('production'),
            true,
            false,
            'lax'
        );
    }

    public function logout()
    {
        return response()->json([
            'message' => '登出成功'
        ])->withCookie('access_token');
    }

    public function user(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        return response()->json([
            'user' => $user,
        ]);
    }

    public function isLogin(Request $request)
    {
        $token = $request->cookie('access_token');

        if (!$token) {
            return response()->json([
                'message' => '未登入'
            ], 401);
        }

        $isLogin = $this->authService->isLogin($token);

        if (!$isLogin) {
            return response()->json([
                'message' => '未登入'
            ], 401);
        }

        return response()->json([
            'message' => '已登入'
        ], 200);
    }

    public function getUserRoles(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $data = $user->roles->sortBy('level')->values();

        return response()->json([
            'roles' => $data
        ], 200);
    }
}
