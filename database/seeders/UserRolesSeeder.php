<?php

namespace Database\Seeders;

use App\Models\UserRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // admin
        UserRoles::create([
            'user_id' => 1,
            'role_id' => 1
        ]);

        UserRoles::create([
            'user_id' => 1,
            'role_id' => 2
        ]);

        UserRoles::create([
            'user_id' => 1,
            'role_id' => 3
        ]);

        // teacher
        UserRoles::create([
            'user_id' => 2,
            'role_id' => 2
        ]);

        // student
        UserRoles::create([
            'user_id' => 3,
            'role_id' => 3
        ]);
    }
}
