<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Production-safe defaults: seed authorization definitions only.
        // Create a real administrator interactively with `php artisan bni:admin:create`.
        $this->call([RolePermissionSeeder::class, UserSeeder::class, ProjectSeeder::class]);
    }
}
