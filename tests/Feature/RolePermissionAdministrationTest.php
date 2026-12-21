<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionAdministrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_super_admin_can_create_a_custom_role_and_assign_permissions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');

        $this->actingAs($admin)->post(route('admin.roles.store'), [
            'name' => 'regional-reviewer', 'permissions' => ['projects.view', 'updates.view'],
        ])->assertRedirect();

        $role = Role::findByName('regional-reviewer');
        $this->assertTrue($role->hasPermissionTo('projects.view'));
        $this->assertTrue($role->hasPermissionTo('updates.view'));
    }

    public function test_protected_roles_cannot_be_modified_or_deleted(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $role = Role::findByName('system-admin');

        $this->actingAs($admin)->put(route('admin.roles.update', $role), ['permissions' => []])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.roles.destroy', $role))->assertForbidden();
    }

    public function test_custom_role_cannot_be_deleted_while_assigned_to_a_user(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        $role = Role::create(['name' => 'regional-reviewer', 'guard_name' => 'web']);
        $employee = User::factory()->create();
        $employee->assignRole($role);

        $this->actingAs($admin)->delete(route('admin.roles.destroy', $role))->assertUnprocessable();
        $this->assertDatabaseHas('roles', ['id' => $role->id, 'name' => 'regional-reviewer']);
    }
}
