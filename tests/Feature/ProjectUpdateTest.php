<?php

namespace Tests\Feature;

use App\Models\ActivityProgressHistory;
use App\Models\NotificationLog;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectProgress;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectUpdateTest extends TestCase
{
    use RefreshDatabase;

    private Project $project;
    private ProjectProgress $category;
    private ProjectActivity $activity;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        $this->project = Project::create([
            'project_code' => 'BNI-UPD-001', 'name' => 'Update Test Project', 'slug' => 'update-test-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.com', 'status' => 'active',
        ]);
        $this->category = $this->project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $this->activity = $this->category->activities()->create([
            'project_id' => $this->project->id, 'name' => 'Foundation Work', 'weight' => 100,
            'completion_percentage' => 20, 'status' => 'in_progress', 'sort_order' => 1, 'is_active' => true,
        ]);
    }

    private function createProgressUpdate(): ProjectUpdate
    {
        return $this->project->updates()->create([
            'project_progress_id' => $this->category->id, 'project_activity_id' => $this->activity->id,
            'created_by' => auth()->id(), 'title' => 'Foundation reached 60%', 'body' => 'Work has progressed.',
            'update_type' => 'progress', 'proposed_completion' => 60, 'status' => 'draft',
        ]);
    }

    public function test_pending_update_does_not_change_official_activity_progress(): void
    {
        $update = $this->createProgressUpdate();
        $this->post(route('admin.projects.updates.submit', [$this->project, $update]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('project_updates', ['id' => $update->id, 'status' => 'pending']);
        $this->assertSame('20.00', $this->activity->fresh()->completion_percentage);
        $this->assertDatabaseCount('activity_progress_histories', 0);
    }

    public function test_publishing_applies_progress_once_and_creates_audit_and_notification_intent(): void
    {
        $update = $this->createProgressUpdate();
        $this->post(route('admin.projects.updates.submit', [$this->project, $update]));
        $this->post(route('admin.projects.updates.publish', [$this->project, $update]))->assertSessionHasNoErrors();

        $this->assertSame('60.00', $this->activity->fresh()->completion_percentage);
        $this->assertDatabaseHas('activity_progress_histories', [
            'project_update_id' => $update->id, 'previous_completion' => '20.00', 'new_completion' => '60.00',
        ]);
        $this->assertDatabaseHas('project_updates', ['id' => $update->id, 'status' => 'published']);
        $this->assertDatabaseHas('notification_logs', ['project_update_id' => $update->id, 'event' => 'update_published', 'recipient' => 'director@example.com']);

        $this->post(route('admin.projects.updates.publish', [$this->project, $update]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('activity_progress_histories', 1);
        $this->assertDatabaseCount('notification_logs', 1);
        $this->assertSame('60.00', $this->activity->fresh()->completion_percentage);
    }

    public function test_rejected_update_does_not_apply_progress(): void
    {
        $update = $this->createProgressUpdate();
        $this->post(route('admin.projects.updates.submit', [$this->project, $update]));
        $this->post(route('admin.projects.updates.reject', [$this->project, $update]), ['review_note' => 'Please provide supporting evidence.']);

        $this->assertSame('20.00', $this->activity->fresh()->completion_percentage);
        $this->assertDatabaseHas('project_updates', ['id' => $update->id, 'status' => 'rejected']);
        $this->assertDatabaseCount('activity_progress_histories', 0);
    }

    public function test_general_announcement_can_be_published_without_progress_change(): void
    {
        $update = $this->project->updates()->create([
            'created_by' => auth()->id(), 'title' => 'Site announcement', 'body' => 'General project information.',
            'update_type' => 'announcement', 'status' => 'draft',
        ]);
        $this->post(route('admin.projects.updates.submit', [$this->project, $update]));
        $this->post(route('admin.projects.updates.publish', [$this->project, $update]))->assertSessionHasNoErrors();

        $this->assertSame('20.00', $this->activity->fresh()->completion_percentage);
        $this->assertDatabaseCount('activity_progress_histories', 0);
        $this->assertDatabaseHas('notification_logs', ['project_update_id' => $update->id]);
    }
}
