<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        $permissions = [
            'Create Event',
            'modifier Event',
            'supprimer Event',
            'view Event',
            'Create categorie',
            'modifier categorie',
            'supprimer categorie',
            'view categorie',
            'view inscription event',
            'inscrire event',
            'annuler inscription',
        ];

        // Create permissions safely
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => $guard]
            );
        }

        // Create roles safely
        $roleAdmin = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => $guard]
        );

        $roleUser = Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => $guard]
        );

        // Assign permissions (now guaranteed to exist)
        $roleAdmin->syncPermissions([
            'Create Event',
            'modifier Event',
            'supprimer Event',
            'view Event',
            'Create categorie',
            'modifier categorie',
            'supprimer categorie',
            'view categorie',
            'view inscription event',
        ]);

        $roleUser->syncPermissions([
            'view Event',
            'inscrire event',
            'annuler inscription',
            'view inscription event',
        ]);
    }
}
