<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        $roleUser = Role::where('name', 'user')
            ->where('guard_name', $guard)
            ->firstOrFail();

        $roleAdmin = Role::where('name', 'Admin')
            ->where('guard_name', $guard)
            ->firstOrFail();

        $users = [
            [
                'name' => 'Yassine Daoud',
                'email' => 'yassine@gmail.com',
                'role' => $roleUser,
            ],
            [
                'name' => 'Amine Bouayed',
                'email' => 'amine@gmail.com',
                'role' => $roleUser,
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'role' => $roleAdmin,
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']], // unique key
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                ]
            );

            // Ensure role assignment is always correct
            $user->syncRoles([$data['role']]);
        }
    }
}
