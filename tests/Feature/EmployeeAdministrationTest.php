<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmployeeAdministrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Notification::fake();
    }

    private function administrator(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('super-admin');
        return $admin;
    }

    public function test_super_admin_can_view_employee_directory(): void
    {
        $admin = $this->administrator();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_administrator_can_create_employee_with_department_and_role(): void
    {
        $admin = $this->administrator();
        $department = Department::create(['name' => 'Information Technology', 'code' => 'IT']);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'employee_id' => 'BNI-EMP-1001',
            'name' => 'Test Employee',
            'email' => 'employee@example.test',
            'phone' => '+8801700000000',
            'designation' => 'Assistant Manager',
            'department_id' => $department->id,
            'role' => 'employee',
        ]);

        $response->assertRedirect();
        $employee = User::where('email', 'employee@example.test')->firstOrFail();
        $this->assertSame('BNI-EMP-1001', $employee->employee_id);
        $this->assertSame($department->id, $employee->department_id);
        $this->assertTrue($employee->hasRole('employee'));
        $this->assertTrue($employee->is_active);
        Notification::assertSentTo($employee, \Illuminate\Auth\Notifications\VerifyEmail::class);
    }

    public function test_administrator_can_update_employee_profile(): void
    {
        $admin = $this->administrator();
        $employee = User::factory()->create(['name' => 'Old Name']);
        $employee->assignRole('employee');

        $this->actingAs($admin)->put(route('admin.users.update', $employee), [
            'employee_id' => 'BNI-EMP-1002',
            'name' => 'Updated Employee',
            'email' => $employee->email,
            'phone' => '01700000000',
            'designation' => 'Officer',
            'department_id' => null,
            'role' => 'employee',
        ])->assertRedirect(route('admin.users.show', $employee));

        $this->assertDatabaseHas('users', ['id' => $employee->id, 'name' => 'Updated Employee', 'employee_id' => 'BNI-EMP-1002']);
    }

    public function test_administrator_can_deactivate_employee_and_inactive_user_is_blocked(): void
    {
        $admin = $this->administrator();
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        $this->actingAs($admin)->patch(route('admin.users.status', $employee))->assertRedirect();
        $this->assertFalse($employee->fresh()->is_active);

        $this->actingAs($employee->fresh())->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_employee_without_user_administration_permission_cannot_open_directory(): void
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');
        $this->actingAs($employee)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_departments_can_be_created_by_super_admin(): void
    {
        $admin = $this->administrator();
        $this->actingAs($admin)->post(route('admin.departments.store'), [
            'name' => 'Finance & Accounts',
            'code' => 'FIN',
            'description' => 'Finance department',
        ])->assertRedirect();

        $this->assertDatabaseHas('departments', ['code' => 'FIN', 'name' => 'Finance & Accounts']);
    }
}
