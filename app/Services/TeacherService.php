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
    
    public function getTeacherList()
    {
        $data = User::where('roles',Roles::TEACHER)->get();

        return $data;
    }
}
