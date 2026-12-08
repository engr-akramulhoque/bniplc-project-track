<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectMilestone;
use App\Models\ProjectMilestoneUpdate;
use App\Models\User;
use App\Jobs\SendMilestoneUpdateNotification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HybridMilestoneWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
    }

    private function project(string $code = 'BNI-HYB-001'): Project
    {
        return Project::create([
            'project_code' => $code, 'name' => 'Hybrid Milestone Project', 'slug' => strtolower($code),
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.com', 'status' => 'active',
        ]);
    }

    public function test_activity_linked_milestone_completion_is_derived_from_official_activity_progress(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structure', 'weight' => 100, 'is_active' => true]);
        $activity = $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 100, 'completion_percentage' => 45, 'is_active' => true]);
        $milestone = $project->milestones()->create([
            'milestone_type' => 'activity', 'project_activity_id' => $activity->id,
            'title' => 'Foundation milestone', 'target_date' => now()->addMonth(), 'status' => 'planned',
        ]);

        $this->assertSame(45.0, $milestone->fresh()->progress);
        $activity->update(['completion_percentage' => 100, 'status' => 'completed']);
        $this->assertSame(100.0, $milestone->fresh()->progress);
        $this->assertSame('completed', $milestone->fresh()->status);
    }

    public function test_standalone_milestone_uses_only_approved_updates_for_progress(): void
    {
        Queue::fake();
        $project = $this->project('BNI-HYB-002');
        $milestone = $project->milestones()->create([
            'milestone_type' => 'standalone', 'title' => 'Utility connection',
            'target_date' => now()->addMonth(), 'status' => 'planned',
        ]);

        $this->post(route('admin.projects.milestones.updates.store', [$project, $milestone]), [
            'title' => 'Initial progress', 'body' => 'Work has started.', 'proposed_completion' => 60,
        ])->assertRedirect();

        $update = ProjectMilestoneUpdate::firstOrFail();
        $this->assertSame(0.0, $milestone->fresh()->progress);
        $this->post(route('admin.projects.milestones.updates.submit', [$project, $milestone, $update]))->assertRedirect();
        Queue::assertPushed(SendMilestoneUpdateNotification::class);
        $this->assertSame(0.0, $milestone->fresh()->progress);
        $this->post(route('admin.projects.milestones.updates.approve', [$project, $milestone, $update]))->assertRedirect();
        Queue::assertPushed(SendMilestoneUpdateNotification::class, 2);
        $this->assertSame(60.0, $milestone->fresh()->progress);
        $this->assertNotNull($update->fresh()->progress_applied_at);
        $this->post(route('admin.projects.milestones.updates.approve', [$project, $milestone, $update]))->assertForbidden();
        $this->assertSame(60.0, $milestone->fresh()->progress);
    }

    public function test_activity_linked_milestone_must_reference_activity_in_same_project(): void
    {
        $project = $this->project('BNI-HYB-003');
        $other = $this->project('BNI-HYB-004');
        $category = $other->categories()->create(['name' => 'Other', 'weight' => 100, 'is_active' => true]);
        $activity = $category->activities()->create(['project_id' => $other->id, 'name' => 'Other activity', 'weight' => 100, 'is_active' => true]);

        $this->post(route('admin.projects.milestones.store', $project), [
            'title' => 'Invalid link', 'milestone_type' => 'activity', 'project_activity_id' => $activity->id,
            'target_date' => now()->addMonth()->toDateString(), 'status' => 'planned',
        ])->assertSessionHasErrors('project_activity_id');
        $this->assertDatabaseCount('project_milestones', 0);
    }
}
