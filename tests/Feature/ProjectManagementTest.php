<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_project_manager_can_create_project_with_team_and_generated_identifiers(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $teammate = User::factory()->create();
        $department = Department::create(['name' => 'Information Technology', 'code' => 'IT']);

        $response = $this->actingAs($manager)->post(route('projects.store'), [
            'name' => 'Core System Upgrade',
            'category' => 'IT',
            'description' => 'Upgrade internal systems.',
            'start_date' => '2027-01-01',
            'target_completion_date' => '2027-06-30',
            'project_manager_id' => $manager->id,
            'department_id' => $department->id,
            'status' => 'planning',
            'team_members' => [$teammate->id],
        ]);

        $project = Project::where('name', 'Core System Upgrade')->firstOrFail();
        $response->assertRedirect(route('projects.show', $project));
        $this->assertStringStartsWith('BNI-PRJ-', $project->code);
        $this->assertStringStartsWith('BNI/PRJ/', $project->reference_number);
        $this->assertTrue($project->teamMembers()->whereKey($teammate->id)->exists());
        $this->assertDatabaseHas('project_activities', ['project_id' => $project->id, 'action' => 'created']);
    }

    public function test_project_team_member_can_view_but_unassigned_employee_cannot(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $member = User::factory()->create();
        $member->assignRole('employee');
        $outsider = User::factory()->create();
        $outsider->assignRole('employee');
        $project = Project::create([
            'code' => 'BNI-PRJ-TEST01', 'reference_number' => 'BNI/PRJ/TEST/001',
            'name' => 'Team Project', 'status' => 'active', 'project_manager_id' => $manager->id,
        ]);
        $project->teamMembers()->attach($member->id);

        $this->actingAs($member)->get(route('projects.show', $project))->assertOk();
        $this->actingAs($outsider)->get(route('projects.show', $project))->assertForbidden();
    }

    public function test_project_cover_image_can_be_uploaded(): void
    {
        Storage::fake('local');
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');

        $this->actingAs($manager)->post(route('projects.store'), [
            'name' => 'Image Project', 'status' => 'planning', 'project_manager_id' => $manager->id,
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect();

        $project = Project::where('name', 'Image Project')->firstOrFail();
        $this->assertNotNull($project->cover_image_path);
        Storage::disk('local')->assertExists($project->cover_image_path);
        $this->actingAs($manager)->get(route('projects.cover', $project))->assertOk();
    }

    public function test_project_list_is_available_to_users_with_project_view_permission(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $this->actingAs($manager)->get(route('projects.index'))->assertOk();
    }
}
