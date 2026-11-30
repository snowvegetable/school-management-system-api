<?php

namespace App\Services;

use App\Enums\Roles;
use App\Models\User;

class TeacherService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getTeacherList(int $perPage)
    {
        $data = User::whereRelation('roles', 'name', Roles::TEACHER)
            ->where('is_deleted', false)
            ->with('roles')
            ->paginate($perPage);

        return $data;
    }
}
