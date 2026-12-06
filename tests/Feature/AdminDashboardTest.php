<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
    }

    private function project(string $code, string $status, string $name): Project
    {
        return Project::create([
            'project_code' => $code,
            'name' => $name,
            'slug' => strtolower($code),
            'location' => 'Dhaka',
            'director_name' => 'Project Director',
            'director_email' => 'director@example.com',
            'status' => $status,
        ]);
    }

    public function test_dashboard_displays_project_statistics_and_single_page_overview_sections(): void
    {
        $this->project('BNI-DASH-001', 'active', 'Active Project');
        $this->project('BNI-DASH-002', 'completed', 'Completed Project');
        $this->project('BNI-DASH-003', 'on_hold', 'On Hold Project');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Project Welcome & Overview')
            ->assertSee('Total Projects')
            ->assertSee('Active Projects')
            ->assertSee('Completed Projects')
            ->assertSee('On-hold Projects')
            ->assertSee('Project progress overview')
            ->assertSee('Project status distribution')
            ->assertSee('Development Milestones')
            ->assertSee('Progress by Category')
            ->assertSee('Latest Live Updates')
            ->assertSee('Active Project')
            ->assertSee('Completed Project')
            ->assertSee('On Hold Project')
            ->assertSee('Director Details')
            ->assertSee('Director Archive');
    }

    public function test_dashboard_search_and_status_filters_work_together(): void
    {
        $this->project('BNI-DASH-004', 'active', 'Gulshan Residential Project');
        $this->project('BNI-DASH-005', 'completed', 'Uttara Commercial Project');

        $this->get(route('dashboard', ['search' => 'Gulshan', 'status' => 'active']))
            ->assertOk()
            ->assertSee('Gulshan Residential Project')
            ->assertDontSee('Uttara Commercial Project');
    }

    public function test_project_welcome_page_renders_real_milestones_categories_and_published_updates(): void
    {
        $project = $this->project('BNI-DASH-007', 'active', 'Welcome Page Sample Project');
        $category = $project->categories()->create([
            'name' => 'Structural Work',
            'weight' => 100,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $category->activities()->create([
            'project_id' => $project->id,
            'name' => 'Foundation Work',
            'weight' => 100,
            'completion_percentage' => 65,
            'status' => 'in_progress',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $project->milestones()->create([
            'title' => 'Foundation Completion',
            'target_date' => now()->addDays(10)->toDateString(),
            'status' => 'in_progress',
        ]);
        $project->updates()->create([
            'title' => 'Foundation work update',
            'body' => 'Foundation work is progressing according to schedule.',
            'update_type' => 'informational',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Foundation Completion')
            ->assertSee('Structural Work')
            ->assertSee('65.0%')
            ->assertSee('Foundation work update');
    }

    public function test_dashboard_shows_director_report_and_archive_links_for_each_project(): void
    {
        $project = $this->project('BNI-DASH-006', 'active', 'Director Link Project');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('/project-report/'.$project->slug, false)
            ->assertSee('/project-report/'.$project->slug.'/updates', false);
    }
}
