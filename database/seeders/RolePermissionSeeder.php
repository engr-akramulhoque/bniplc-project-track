<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard', 'view projects', 'create projects', 'edit projects', 'archive projects',
            'manage categories', 'manage activities', 'manage updates', 'publish updates',
            'manage milestones', 'view progress history', 'manage director links', 'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::where('guard_name', 'web')->get());

        $manager = Role::firstOrCreate(['name' => 'Project Manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'view dashboard', 'view projects', 'create projects', 'edit projects',
            'manage categories', 'manage activities', 'manage updates', 'publish updates',
            'manage milestones', 'view progress history', 'manage director links',
        ]);

        $viewer = Role::firstOrCreate(['name' => 'Viewer', 'guard_name' => 'web']);
        $viewer->syncPermissions(['view dashboard', 'view projects', 'view progress history']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
