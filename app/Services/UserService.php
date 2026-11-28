<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function deleteUser(int $UserId): void
    {
        $user = User::findOrFail($UserId);
        $user->update(['is_deleted' => true]);
    }
}
