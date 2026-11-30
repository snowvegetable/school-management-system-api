<?php

namespace Database\Seeders;

use App\Enums\Roles;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRoles;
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
        ]);

        User::factory()->create([
            'name' => 'teacher',
            'email' => 'teacher@gmail.com',
            'phone_number' => "0912345678",
        ]);

        User::factory()->create([
            'name' => 'student',
            'email' => 'student@gmail.com',
            'phone_number' => "0912345678",
        ]);


        User::factory()
            ->count(100)
            ->create()
            ->each(function(User $user){
                UserRoles::create([
                    'user_id' => $user->id,
                    'role_id' => 2
                ]);
            });

        User::factory()
            ->count(100)
            ->create()
            ->each(function(User $user){
                UserRoles::create([
                    'user_id' => $user->id,
                    'role_id' => 3
                ]);
            });
    }
}
