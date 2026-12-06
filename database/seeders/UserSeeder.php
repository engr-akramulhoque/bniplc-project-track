<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@bniplc.com')],
            [
                'name' => env('SEED_ADMIN_NAME', 'BNI ProjectTrack Administrator'),
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['Admin']);

        $manager = User::updateOrCreate(
            ['email' => 'project.manager@bniplc.test'],
            ['name' => 'Demo Project Manager', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );
        $manager->syncRoles(['Project Manager']);

        $viewer = User::updateOrCreate(
            ['email' => 'project.viewer@bniplc.test'],
            ['name' => 'Demo Viewer', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );
        $viewer->syncRoles(['Viewer']);
    }
}
