<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectMilestoneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
    }

    private function project(string $code): Project
    {
        return Project::create(['project_code' => $code, 'name' => 'Milestone '.$code, 'slug' => strtolower($code), 'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.com', 'status' => 'active']);
    }

    public function test_administrator_can_create_and_update_project_milestones(): void
    {
        $project = $this->project('BNI-MILE-001');
        $this->post(route('admin.projects.milestones.store', $project), ['title' => 'Foundation completed', 'description' => 'Complete foundation work', 'target_date' => '2027-01-31', 'status' => 'planned', 'sort_order' => 1])->assertRedirect();
        $milestone = ProjectMilestone::firstOrFail();
        $this->assertSame($project->id, $milestone->project_id);
        $this->put(route('admin.projects.milestones.update', [$project, $milestone]), ['title' => 'Foundation completed', 'target_date' => '2027-02-15', 'completed_at' => '2027-02-10', 'status' => 'completed', 'sort_order' => 1])->assertRedirect();
        $this->assertDatabaseHas('project_milestones', ['id' => $milestone->id, 'status' => 'completed', 'target_date' => '2027-02-15']);
    }

    public function test_milestone_cannot_be_managed_through_another_project(): void
    {
        $project = $this->project('BNI-MILE-002');
        $other = $this->project('BNI-MILE-003');
        $milestone = $other->milestones()->create(['title' => 'Other project milestone', 'target_date' => '2027-01-31', 'status' => 'planned']);
        $this->get(route('admin.projects.milestones.edit', [$project, $milestone]))->assertNotFound();
        $this->delete(route('admin.projects.milestones.destroy', [$project, $milestone]))->assertNotFound();
    }
}
