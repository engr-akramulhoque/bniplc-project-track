<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectAccessLink;
use App\Models\User;
use App\Services\ProjectReportLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicWelcomePageTest extends TestCase
{
    use RefreshDatabase;

    private function project(string $code, string $status = 'active'): Project
    {
        return Project::create([
            'project_code' => $code,
            'name' => $code.' Development Project',
            'slug' => Str::slug($code),
            'location' => 'Gulshan, Dhaka',
            'director_name' => 'Project Director',
            'director_email' => 'director@example.test',
            'status' => $status,
        ]);
    }

    public function test_guest_can_open_public_homepage_without_login_or_dashboard_redirect(): void
    {
        config(['project-reporting.secure_url' => false]);
        $project = $this->project('BNI-HOME-001');
        $project->milestones()->create(['title' => 'Planning Complete', 'target_date' => now()->toDateString(), 'status' => 'completed']);
        $project->updates()->create([
            'title' => 'Public Site Update', 'body' => 'Published progress update',
            'update_type' => 'informational', 'status' => 'published', 'published_at' => now(),
        ]);
        $project->updates()->create([
            'title' => 'Internal Draft', 'body' => 'This must remain private',
            'update_type' => 'informational', 'status' => 'draft',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('welcome')
            ->assertSee('Project Progress &amp; Development Overview', false)
            ->assertSee('Development Milestones')
            ->assertSee('BNI-HOME-001 Development Project')
            ->assertSee('Planning Complete')
            ->assertSee('Public Site Update')
            ->assertSee('/project-report/'.Str::slug('BNI-HOME-001'), false)
            ->assertDontSee('Internal Draft')
            ->assertDontSee('This must remain private');
    }

    public function test_authenticated_user_also_sees_public_welcome_page_at_root(): void
    {
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        $this->project('BNI-HOME-002');

        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('welcome')
            ->assertSee('Admin Dashboard');
    }

    public function test_public_homepage_search_and_status_filter_work(): void
    {
        $this->project('BNI-HOME-003', 'active');
        $this->project('BNI-HOME-004', 'completed');

        $this->get(route('home', ['search' => 'HOME-003', 'status' => 'active']))
            ->assertOk()
            ->assertSee('BNI-HOME-003 Development Project')
            ->assertDontSee('BNI-HOME-004 Development Project');
    }

    public function test_public_homepage_never_discloses_secure_bearer_report_tokens(): void
    {
        $project = $this->project('BNI-HOME-005');
        $token = Str::random(64);
        $links = app(ProjectReportLinkService::class);
        ProjectAccessLink::create([
            'project_id' => $project->id,
            'token_hash' => $links->fingerprint($token),
            'is_active' => true,
        ]);
        config(['project-reporting.secure_url' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Secure report links are enabled')
            ->assertDontSee($token)
            ->assertDontSee('/project-report/'.$token, false);
    }

    public function test_archived_projects_are_not_listed_on_public_homepage(): void
    {
        $this->project('BNI-HOME-006', 'archived');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('BNI-HOME-006 Development Project');
    }
}
