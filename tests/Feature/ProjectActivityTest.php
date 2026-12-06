<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectActivityTest extends TestCase
{
    use RefreshDatabase;

    private function project(string $code = 'BNI-ACT-001'): Project
    {
        return Project::create([
            'project_code' => $code,
            'name' => 'Activity Test Project',
            'slug' => strtolower($code),
            'location' => 'Dhaka',
            'director_name' => 'Test Director',
            'director_email' => 'director@example.com',
            'status' => 'active',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
    }

    public function test_activity_is_created_inactive_and_scoped_to_its_category(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);

        $this->post(route('admin.projects.categories.activities.store', [$project, $category->id]), [
            'name' => 'Foundation Work', 'description' => 'Foundation construction', 'sort_order' => 1,
        ])->assertRedirect(route('admin.projects.categories.activities.index', [$project, $category->id]));

        $this->assertDatabaseHas('project_activities', [
            'project_id' => $project->id,
            'project_progress_id' => $category->id,
            'name' => 'Foundation Work',
            'weight' => '0.00',
            'completion_percentage' => '0.00',
            'status' => 'not_started',
            'is_active' => 0,
        ]);
    }

    public function test_active_activity_weights_must_total_exactly_one_hundred(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $first = $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 0, 'sort_order' => 1]);
        $second = $category->activities()->create(['project_id' => $project->id, 'name' => 'Columns', 'weight' => 0, 'sort_order' => 2]);

        $this->put(route('admin.projects.categories.activities.allocation', [$project, $category->id]), [
            'activities' => [
                $first->id => ['weight' => '60.00', 'is_active' => '1'],
                $second->id => ['weight' => '39.99', 'is_active' => '1'],
            ],
        ])->assertSessionHasErrors('activities');

        $this->assertDatabaseHas('project_activities', ['id' => $first->id, 'is_active' => 0]);
        $this->assertDatabaseHas('project_activities', ['id' => $second->id, 'is_active' => 0]);
    }

    public function test_valid_activity_allocation_is_saved_without_redistribution(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $first = $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 0, 'sort_order' => 1]);
        $second = $category->activities()->create(['project_id' => $project->id, 'name' => 'Columns', 'weight' => 0, 'sort_order' => 2]);

        $this->put(route('admin.projects.categories.activities.allocation', [$project, $category->id]), [
            'activities' => [
                $first->id => ['weight' => '65.50', 'is_active' => '1'],
                $second->id => ['weight' => '34.50', 'is_active' => '1'],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('project_activities', ['id' => $first->id, 'weight' => '65.50', 'is_active' => 1]);
        $this->assertDatabaseHas('project_activities', ['id' => $second->id, 'weight' => '34.50', 'is_active' => 1]);
    }

    public function test_category_and_project_progress_are_calculated_from_active_weights(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 60, 'sort_order' => 1, 'is_active' => true]);
        $project->categories()->create(['name' => 'Finishing', 'weight' => 40, 'sort_order' => 2, 'is_active' => true]);
        $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 30, 'completion_percentage' => 100, 'sort_order' => 1, 'is_active' => true]);
        $category->activities()->create(['project_id' => $project->id, 'name' => 'Columns', 'weight' => 70, 'completion_percentage' => 50, 'sort_order' => 2, 'is_active' => true]);

        $this->assertSame(65.0, $category->fresh()->progress);
        $this->assertSame(39.0, $project->fresh()->progress);
    }

    public function test_activity_completion_can_only_change_through_published_project_updates(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $activity = $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 100, 'completion_percentage' => 0, 'sort_order' => 1, 'is_active' => true]);

        $this->put(route('admin.projects.categories.activities.update', [$project, $category->id, $activity->id]), [
            'name' => 'Foundation', 'sort_order' => 1, 'completion_percentage' => '75.00', 'status' => 'in_progress',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('project_activities', ['id' => $activity->id, 'completion_percentage' => '0.00', 'status' => 'not_started']);

        $this->put(route('admin.projects.categories.activities.update', [$project, $category->id, $activity->id]), [
            'name' => 'Foundation', 'sort_order' => 1, 'status' => 'on_hold',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('project_activities', ['id' => $activity->id, 'completion_percentage' => '0.00', 'status' => 'on_hold']);
    }

    public function test_activity_from_another_category_cannot_be_edited(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $otherCategory = $project->categories()->create(['name' => 'Finishing', 'weight' => 0, 'sort_order' => 2]);
        $activity = $otherCategory->activities()->create(['project_id' => $project->id, 'name' => 'Painting', 'weight' => 0, 'sort_order' => 1]);

        $this->get(route('admin.projects.categories.activities.edit', [$project, $category->id, $activity->id]))->assertNotFound();
    }

    public function test_category_with_activities_cannot_be_deleted_even_when_category_is_inactive(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 0, 'sort_order' => 1, 'is_active' => false]);
        $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 0, 'sort_order' => 1]);

        $this->delete(route('admin.projects.categories.destroy', [$project, $category->id]))->assertSessionHas('error');
        $this->assertDatabaseHas('project_progress', ['id' => $category->id]);
    }

    public function test_active_activity_cannot_be_deleted(): void
    {
        $project = $this->project();
        $category = $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $activity = $category->activities()->create(['project_id' => $project->id, 'name' => 'Foundation', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);

        $this->delete(route('admin.projects.categories.activities.destroy', [$project, $category->id, $activity->id]))->assertSessionHas('error');
        $this->assertDatabaseHas('project_activities', ['id' => $activity->id]);
    }
}
