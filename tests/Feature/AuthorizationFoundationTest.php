<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthorizationFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_seven_organizational_roles_and_permissions_are_seeded(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->assertDatabaseCount('roles', 7);
        $this->assertSame(count(RolePermissionSeeder::PERMISSIONS), Permission::count());

        foreach (array_keys(RolePermissionSeeder::ROLE_LABELS) as $roleName) {
            $this->assertDatabaseHas('roles', ['name' => $roleName, 'guard_name' => 'web']);
        }

        $this->assertTrue(Role::findByName('project-manager')->hasPermissionTo('projects.create'));
        $this->assertFalse(Role::findByName('employee')->hasPermissionTo('projects.delete'));
    }

    public function test_configured_initial_admin_is_assigned_super_admin_role(): void
    {
        config([
            'projecttrack.initial_admin.name' => 'Test Administrator',
            'projecttrack.initial_admin.email' => 'admin@example.test',
            'projecttrack.initial_admin.password' => 'test-password',
        ]);

        $this->seed(RolePermissionSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertTrue($admin->hasRole('super-admin'));
        $this->assertTrue($admin->can('users.manage'));
    }

    public function test_direct_user_permissions_are_supported_alongside_roles(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('employee');
        $user->givePermissionTo('reports.view');

        $this->assertTrue($user->can('updates.create'));
        $this->assertTrue($user->can('reports.view'));
        $this->assertFalse($user->can('reports.export'));
    }

    public function test_project_policy_uses_the_users_granted_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        $this->assertTrue(Gate::forUser($manager)->allows('create', 'App\\Models\\Project'));
        $this->assertFalse(Gate::forUser($employee)->allows('create', 'App\\Models\\Project'));
        $this->assertTrue(Gate::forUser($manager)->allows('viewAny', 'App\\Models\\Milestone'));
    }

    public function test_dashboard_route_requires_dashboard_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        $this->actingAs($employee)->get('/dashboard')->assertOk();

        $unassigned = User::factory()->create();
        $this->actingAs($unassigned)->get('/dashboard')->assertForbidden();
    }

    public function test_super_admin_bypasses_policy_permissions(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('super-admin');

        $this->assertTrue(Gate::forUser($user)->allows('projects.delete'));
        $this->assertTrue(Gate::forUser($user)->allows('users.manage'));
    }
}
