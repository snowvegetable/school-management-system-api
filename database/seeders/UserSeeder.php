<?php

namespace Database\Seeders;

use App\Enums\Roles;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'phone_number' => "0912345678",
            'roles' => Roles::ADMIN
        ]);

        User::factory()->create([
            'name' => 'teacher',
            'email' => 'teacher@gmail.com',
            'phone_number' => "0912345678",
            'roles' => Roles::TEACHER
        ]);

        User::factory()->create([
            'name' => 'student',
            'email' => 'student@gmail.com',
            'phone_number' => "0912345678",
            'roles' => Roles::STUDENT
        ]);
    }
}
