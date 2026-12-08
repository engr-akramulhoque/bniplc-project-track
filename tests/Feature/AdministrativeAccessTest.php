<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrativeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_can_read_projects_but_cannot_create_or_change_them(): void
    {
        $project = Project::create([
            'project_code' => 'BNI-ACL-001', 'name' => 'Permission Project', 'slug' => 'permission-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.com', 'status' => 'active',
        ]);
        $viewer = User::factory()->create(['email_verified_at' => now()]);
        $viewer->syncRoles(['Viewer']);

        $this->actingAs($viewer)->get(route('admin.projects.index'))->assertOk();
        $this->actingAs($viewer)->get(route('admin.projects.create'))->assertForbidden();
        $this->actingAs($viewer)->put(route('admin.projects.update', $project), [])->assertForbidden();
    }

    public function test_inactive_user_cannot_access_authenticated_application_routes(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'is_active' => false]);
        $this->actingAs($user)->get(route('dashboard'))->assertForbidden();
    }
}
