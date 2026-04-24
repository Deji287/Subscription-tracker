<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'view own subscriptions',
            'view any subscription',
            'create subscription',
            'edit own subscription',
            'edit any subscription',
            'delete own subscription',
            'delete any subscription',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'api']);
        }

        // Admin role – gets all permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        $admin->givePermissionTo(Permission::all());

        // User role – only own resources
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'api']);
        $user->givePermissionTo([
            'view own subscriptions',
            'create subscription',
            'edit own subscription',
            'delete own subscription',
        ]);
    }
}
