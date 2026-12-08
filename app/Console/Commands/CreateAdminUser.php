<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class CreateAdminUser extends Command
{
    protected $signature = 'bni:admin:create
                            {--name= : Administrator name}
                            {--email= : Administrator email address}';

    protected $description = 'Create or promote a BNI ProjectTrack administrator';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Administrator name');
        $email = $this->option('email') ?: $this->ask('Administrator email');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Please provide a valid email address.');

            return self::FAILURE;
        }

        $password = $this->secret('Administrator password (minimum 12 characters)');
        if (! is_string($password) || strlen($password) < 12) {
            $this->components->error('Password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $confirmation = $this->secret('Confirm password');
        if (! hash_equals($password, (string) $confirmation)) {
            $this->components->error('The passwords do not match.');

            return self::FAILURE;
        }

        (new \Database\Seeders\RolePermissionSeeder())->run();
        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        $user = User::firstOrNew(['email' => mb_strtolower($email)]);
        $user->name = $name;
        $user->password = $password;
        $user->email_verified_at = now();
        $user->is_active = true;
        $user->save();
        $user->syncRoles([$role]);

        $this->components->info("Administrator account is ready: {$user->email}");

        return self::SUCCESS;
    }
}
