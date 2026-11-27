<?php

namespace App\Services;

use App\Enums\Roles;
use App\Models\User;

class StudentServices
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getStudentList($perPage)
    {
        $data = User::whereRelation('roles', 'name', Roles::STUDENT)
            ->where('is_deleted', false)
            ->with('roles')
            ->paginate($perPage);

        return $data;
    }
}
