<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectProgressCategoryTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Project
    {
        return Project::create([
            'project_code' => 'BNI-TEST-001',
            'name' => 'Test Development',
            'slug' => 'test-development',
            'location' => 'Dhaka',
            'director_name' => 'Test Director',
            'director_email' => 'director@example.com',
            'status' => 'active',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create([
            'email_verified_at' => now(),
        ]));
    }

    public function test_category_is_created_as_inactive_and_project_scoped(): void
    {
        $project = $this->project();

        $response = $this->post(route('admin.projects.categories.store', $project), [
            'name' => 'Structural Work',
            'description' => 'Foundation and frame',
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.projects.categories.index', $project));

        $this->assertDatabaseHas('project_progress', [
            'project_id' => $project->id,
            'name' => 'Structural Work',
            'weight' => '0.00',
            'is_active' => 0,
        ]);
    }

    public function test_allocation_requires_exactly_one_hundred_percent_for_active_categories(): void
    {
        $project = $this->project();
        $first = $project->categories()->create(['name' => 'Structural', 'weight' => 60, 'sort_order' => 1]);
        $second = $project->categories()->create(['name' => 'Architectural', 'weight' => 40, 'sort_order' => 2]);

        $response = $this->put(route('admin.projects.categories.allocation', $project), [
            'categories' => [
                $first->id => ['weight' => '60.00', 'is_active' => '1'],
                $second->id => ['weight' => '39.99', 'is_active' => '1'],
            ],
        ]);

        $response->assertSessionHasErrors('categories');
        $this->assertDatabaseHas('project_progress', ['id' => $first->id, 'is_active' => 0]);
        $this->assertDatabaseHas('project_progress', ['id' => $second->id, 'is_active' => 0]);
    }

    public function test_valid_allocation_is_saved_without_redistribution(): void
    {
        $project = $this->project();
        $first = $project->categories()->create(['name' => 'Structural', 'weight' => 0, 'sort_order' => 1]);
        $second = $project->categories()->create(['name' => 'Architectural', 'weight' => 0, 'sort_order' => 2]);

        $response = $this->put(route('admin.projects.categories.allocation', $project), [
            'categories' => [
                $first->id => ['weight' => '65.50', 'is_active' => '1'],
                $second->id => ['weight' => '34.50', 'is_active' => '1'],
            ],
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('project_progress', ['id' => $first->id, 'weight' => '65.50', 'is_active' => 1]);
        $this->assertDatabaseHas('project_progress', ['id' => $second->id, 'weight' => '34.50', 'is_active' => 1]);
    }

    public function test_active_category_cannot_be_deleted(): void
    {
        $project = $this->project();
        $category = $project->categories()->create([
            'name' => 'Structural',
            'weight' => 100,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->delete(route('admin.projects.categories.destroy', [$project, $category->id]))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('project_progress', ['id' => $category->id]);
    }

    public function test_category_from_another_project_cannot_be_edited(): void
    {
        $project = $this->project();
        $otherProject = Project::create([
            'project_code' => 'BNI-TEST-002',
            'name' => 'Other Development',
            'slug' => 'other-development',
            'location' => 'Chattogram',
            'director_name' => 'Other Director',
            'director_email' => 'other@example.com',
            'status' => 'active',
        ]);
        $category = $otherProject->categories()->create([
            'name' => 'Other category',
            'weight' => 100,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('admin.projects.categories.edit', [$project, $category->id]))
            ->assertNotFound();
    }
}
