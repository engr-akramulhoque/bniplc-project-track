<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('projecttrack.initial_admin.email');
        $password = config('projecttrack.initial_admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('Initial administrator skipped. Set BNI_ADMIN_EMAIL and BNI_ADMIN_PASSWORD in .env, then run php artisan db:seed --class=AdminUserSeeder.');
            return;
        }

        $user = User::firstOrCreate(
            ['email' => strtolower($email)],
            [
                'name' => config('projecttrack.initial_admin.name', 'BNI PLC Administrator'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $superAdmin = Role::findByName('super-admin', 'web');
        if (! $user->hasRole($superAdmin)) {
            $user->assignRole($superAdmin);
        }

        $this->command?->info('Initial BNI PLC administrator account is ready and assigned the Super Administrator role.');
    }
}
