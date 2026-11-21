<?php

namespace Database\Seeders;

use App\Enums\Roles;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => Roles::ADMIN
        ]);

        Role::create([
            'name' => Roles::TEACHER
        ]);

        Role::create([
            'name' => Roles::STUDENT
        ]);
    }
}
