<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_ADMIN_PASSWORD', 'password');
        if (! is_string($password) || strlen($password) < 8) {
            $this->command?->warn('Skipping administrator seed: set SEED_ADMIN_PASSWORD (minimum 8 characters). Use `php artisan bni:admin:create` for an interactive account instead.');
            return;
        }

        (new RolePermissionSeeder())->run();
        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin = User::updateOrCreate(
            ['email' => mb_strtolower(env('SEED_ADMIN_EMAIL', 'admin@bniplc.com'))],
            [
                'name' => env('SEED_ADMIN_NAME', 'BNI ProjectTrack Administrator'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $admin->syncRoles([$role]);
    }
}
