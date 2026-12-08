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

    public function test_default_database_seeder_creates_roles_without_demo_users_or_project_progress(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('roles', ['name' => 'Admin', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'Project Manager', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'Viewer', 'guard_name' => 'web']);
        $this->assertSame(0, User::count());
        $this->assertSame(0, Project::count());
    }
}
