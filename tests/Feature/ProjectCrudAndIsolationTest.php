<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCrudAndIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
    }

    private function project(string $code, string $slug): Project
    {
        return Project::create([
            'project_code' => $code, 'name' => $code.' Project', 'slug' => $slug,
            'location' => 'Dhaka', 'director_name' => 'Director',
            'director_email' => 'director@example.test', 'status' => 'active',
        ]);
    }

    public function test_project_can_be_created_updated_and_archived(): void
    {
        $this->post(route('admin.projects.store'), [
            'project_code' => 'BNI-CRUD-001', 'name' => 'Test Tower', 'location' => 'Gulshan',
            'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ])->assertRedirect();

        $project = Project::where('project_code', 'BNI-CRUD-001')->firstOrFail();
        $this->assertSame('test-tower', $project->slug);

        $this->put(route('admin.projects.update', $project), [
            'project_code' => 'BNI-CRUD-001', 'name' => 'Test Tower Updated', 'location' => 'Banani',
            'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ])->assertRedirect(route('admin.projects.show', $project));
        $this->assertSame('Test Tower Updated', $project->fresh()->name);

        $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.projects.index'));
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_nested_category_and_update_records_are_scoped_to_their_project(): void
    {
        $first = $this->project('BNI-ISO-001', 'isolation-one');
        $second = $this->project('BNI-ISO-002', 'isolation-two');
        $category = $second->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $update = $second->updates()->create([
            'title' => 'Private update', 'body' => 'Belongs to second project',
            'update_type' => 'informational', 'status' => 'draft', 'created_by' => auth()->id(),
        ]);

        $this->get(route('admin.projects.categories.edit', [$first, $category->id]))->assertNotFound();
        $this->get(route('admin.projects.updates.edit', [$first, $update->id]))->assertNotFound();
        $this->put(route('admin.projects.updates.update', [$first, $update->id]), [
            'title' => 'Tampered', 'body' => 'Tampered', 'update_type' => 'informational',
        ])->assertNotFound();
        $this->assertSame('Private update', $update->fresh()->title);
    }

    public function test_administration_requires_authentication(): void
    {
        auth()->logout();
        $this->get(route('admin.projects.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
