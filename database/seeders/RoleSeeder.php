<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            ['name' => 'Manager', 'description' => 'Can manage assigned properties.'],
            ['name' => 'Blogger', 'description' => 'Can author blog content.'],
            ['name' => 'User', 'description' => 'Regular property owner / browser.'],
            ['name' => 'Super Admin', 'description' => 'Full access to the admin panel.'],
        ];

        foreach ($roles as $role) {
            Role::query()->firstOrCreate(
                ['name' => $role['name'], 'guard_name' => 'web'],
                ['description' => $role['description']]
            );
        }
    }
}
