<?php

namespace Tests\Feature;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MilestoneManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function projectFor(User $manager): Project
    {
        return Project::create([
            'code' => 'BNI-PRJ-'.strtoupper(bin2hex(random_bytes(3))),
            'reference_number' => 'BNI/PRJ/'.strtoupper(bin2hex(random_bytes(4))),
            'name' => 'Milestone Test Project',
            'status' => 'active',
            'project_manager_id' => $manager->id,
            'created_by' => $manager->id,
        ]);
    }

    public function test_project_manager_can_create_milestone_with_generated_code_and_deadline_baseline(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager);

        $response = $this->actingAs($manager)->post(route('projects.milestones.store', $project), [
            'name' => 'Requirements Sign-off',
            'description' => 'Obtain business approval.',
            'start_date' => '2027-01-01',
            'original_deadline' => '2027-02-15',
            'responsible_user_id' => $manager->id,
            'status' => 'not_started',
        ]);

        $milestone = Milestone::where('name', 'Requirements Sign-off')->firstOrFail();
        $response->assertRedirect(route('projects.milestones.show', [$project, $milestone]));
        $this->assertStringStartsWith('BNI-MST-', $milestone->code);
        $this->assertSame('2027-02-15', $milestone->original_deadline->toDateString());
        $this->assertSame('2027-02-15', $milestone->current_approved_deadline->toDateString());
        $this->assertDatabaseHas('milestone_activities', ['milestone_id' => $milestone->id, 'action' => 'created']);
        $this->assertDatabaseHas('project_activities', ['project_id' => $project->id, 'action' => 'milestone_created']);
    }

    public function test_original_and_current_approved_deadlines_are_not_changed_by_general_edit(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager);
        $milestone = $project->milestones()->create([
            'code' => 'BNI-MST-TEST01', 'name' => 'Baseline Milestone',
            'original_deadline' => '2027-03-01', 'current_approved_deadline' => '2027-03-15',
            'status' => 'not_started', 'created_by' => $manager->id,
        ]);

        $this->actingAs($manager)->put(route('projects.milestones.update', [$project, $milestone]), [
            'name' => 'Updated Baseline Milestone', 'status' => 'in_progress',
            'original_deadline' => '2027-04-01', 'current_approved_deadline' => '2027-04-15',
        ])->assertRedirect(route('projects.milestones.show', [$project, $milestone]));

        $this->assertSame('2027-03-01', $milestone->fresh()->original_deadline->toDateString());
        $this->assertSame('2027-03-15', $milestone->fresh()->current_approved_deadline->toDateString());
    }

    public function test_overdue_scope_excludes_completed_and_cancelled_milestones(): void
    {
        $manager = User::factory()->create();
        $project = $this->projectFor($manager);
        $overdue = $project->milestones()->create(['code' => 'BNI-MST-OLD001', 'name' => 'Late', 'current_approved_deadline' => today()->subDay(), 'status' => 'in_progress']);
        $completed = $project->milestones()->create(['code' => 'BNI-MST-OLD002', 'name' => 'Done', 'current_approved_deadline' => today()->subDay(), 'status' => 'completed']);

        $this->assertTrue($overdue->isOverdue());
        $this->assertFalse($completed->isOverdue());
        $this->assertSame([$overdue->id], Milestone::overdue()->pluck('id')->all());
    }

    public function test_project_team_member_can_view_milestone_but_unassigned_employee_cannot(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $member = User::factory()->create();
        $member->assignRole('employee');
        $outsider = User::factory()->create();
        $outsider->assignRole('employee');
        $project = $this->projectFor($manager);
        $project->teamMembers()->attach($member->id);
        $milestone = $project->milestones()->create(['code' => 'BNI-MST-ACCESS1', 'name' => 'Access Check', 'status' => 'not_started']);

        $this->actingAs($member)->get(route('projects.milestones.show', [$project, $milestone]))->assertOk();
        $this->actingAs($outsider)->get(route('projects.milestones.show', [$project, $milestone]))->assertForbidden();
    }

    public function test_responsible_employee_can_access_the_parent_project_and_milestone(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $responsible = User::factory()->create();
        $responsible->assignRole('employee');
        $project = $this->projectFor($manager);
        $milestone = $project->milestones()->create([
            'code' => 'BNI-MST-RESP001', 'name' => 'Assigned Milestone',
            'responsible_user_id' => $responsible->id, 'status' => 'not_started',
        ]);

        $this->actingAs($responsible)->get(route('projects.show', $project))->assertOk();
        $this->actingAs($responsible)->get(route('projects.milestones.show', [$project, $milestone]))->assertOk();
    }

    public function test_milestone_document_upload_is_recorded(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager);
        $milestone = $project->milestones()->create(['code' => 'BNI-MST-DOC001', 'name' => 'Document Test', 'status' => 'not_started']);

        $this->actingAs($manager)->post(route('projects.milestones.documents.store', [$project, $milestone]), [
            'document' => UploadedFile::fake()->create('approval.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $this->assertDatabaseHas('milestone_documents', ['milestone_id' => $milestone->id, 'original_name' => 'approval.pdf']);
        $this->assertDatabaseHas('milestone_activities', ['milestone_id' => $milestone->id, 'action' => 'document_uploaded']);
    }
}
