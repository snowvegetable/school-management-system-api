<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    )
    {
    }

    public function deleteUser(int $id)
    {
        $this->userService->deleteUser($id);

        return response()->json([
            'message' => '刪除成功'
        ]);
    }
}
