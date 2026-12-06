<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_roles_users_and_balanced_demo_projects_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@bniplc.com']);
        $this->assertDatabaseHas('roles', ['name' => 'Admin', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'Project Manager', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'Viewer', 'guard_name' => 'web']);
        $this->assertSame(3, Project::count());

        $admin = User::where('email', 'admin@bniplc.com')->firstOrFail();
        $this->assertTrue($admin->hasRole('Admin'));
        $this->assertTrue($admin->can('publish updates'));

        foreach (Project::with('categories.activities')->get() as $project) {
            $this->assertEqualsWithDelta(100, $project->categories->where('is_active', true)->sum(fn ($category) => (float) $category->weight), 0.001);
            foreach ($project->categories->where('is_active', true) as $category) {
                $this->assertEqualsWithDelta(100, $category->activities->where('is_active', true)->sum(fn ($activity) => (float) $activity->weight), 0.001);
            }
        }
    }
}
