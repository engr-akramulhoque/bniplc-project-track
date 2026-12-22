<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemSettingsSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }


    public function test_web_responses_include_security_headers(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_employee_cannot_open_system_configuration_or_backup_routes(): void
    {
        $employee = User::factory()->create(['email_verified_at' => now()]);
        $employee->assignRole('employee');

        $this->actingAs($employee)->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($employee)->post(route('admin.settings.backup'), ['type' => 'all'])->assertForbidden();
    }

    public function test_system_administrator_can_open_configuration_workspace(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('system-admin');

        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk()->assertSee('Configuration centre');
    }

    public function test_protected_administrator_roles_cannot_be_modified_from_role_matrix(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('system-admin');
        $role = \Spatie\Permission\Models\Role::findByName('system-admin');

        $this->actingAs($admin)->put(route('admin.settings.roles.update', $role), [])->assertForbidden();
    }
}
