<?php

namespace App\Http\Controllers;

use App\DTOs\user\EditUserDTO;
use App\Http\Requests\EditUserFormRequest;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    )
    {
    }

    public function getUserData(string $id)
    {
        $user = $this->userService->getUserData($id);

        return response()->json([
            'message' => '取得成功',
            'data' => $user
        ]);
    }

    public function editUserData(EditUserFormRequest $request, string $id)
    {
        $data = $request->validated();

        $editUserDTO = new EditUserDTO(
            name: $data['name'],
            email: $data['email'],
            phone: $data['phone'],
            address: $data['address']
        );

        $this->userService->editUserData($id, $editUserDTO);

        return response()->json([
            'message' => '編輯成功'
        ]);
    }

    public function deleteUser(string $id)
    {
        $this->userService->deleteUser($id);

        return response()->json([
            'message' => '刪除成功'
        ]);
    }
}
