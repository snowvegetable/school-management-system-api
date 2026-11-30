<?php

namespace App\Services;

use App\DTOs\user\EditUserDTO;
use App\Models\User;

class UserService
{
    public function getUserData(string $id): User
    {
        $user = User::with('roles')->findOrFail($id);
        return $user;
    }

    public function editUserData(string $userId, EditUserDTO $editUserDTO): void
    {
        $user = User::findOrFail($userId);

        $user->update([
            'name' => $editUserDTO->name,
            'email' => $editUserDTO->email,
            'phone_number' => $editUserDTO->phone,
            'mailing_address' => $editUserDTO->address,
        ]);
    }

    public function deleteUser(string $UserId): void
    {
        $user = User::findOrFail($UserId);
        $user->update(['is_deleted' => true]);
    }
}
