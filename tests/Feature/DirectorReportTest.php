<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectAccessLink;
use App\Models\ProjectMilestone;
use App\Models\ProjectProgress;
use App\Models\ProjectUpdate;
use App\Models\User;
use App\Services\ProjectReportLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DirectorReportTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Project
    {
        return Project::create(['project_code' => 'BNI-RPT-001', 'name' => 'Director Test Project', 'slug' => 'director-test-project', 'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.com', 'status' => 'active']);
    }

    public function test_public_report_is_read_only_and_shows_only_published_updates(): void
    {
        $project = $this->project();
        $project->categories()->create(['name' => 'Structural', 'weight' => 100, 'sort_order' => 1, 'is_active' => true]);
        $project->milestones()->create(['title' => 'Foundation complete', 'target_date' => now()->toDateString(), 'status' => 'completed', 'completed_at' => now()->toDateString()]);
        $published = $project->updates()->create(['title' => 'Site progress', 'body' => 'Published report detail', 'update_type' => 'informational', 'status' => 'published', 'published_at' => now()]);
        $project->updates()->create(['title' => 'Internal draft', 'body' => 'Not public', 'update_type' => 'informational', 'status' => 'draft']);

        config(['project-reporting.secure_url' => false]);
        $this->get('/project-report/director-test-project')->assertOk()->assertSee('Director Test Project')->assertSee('Foundation complete')->assertSee('Site progress')->assertDontSee('Internal draft');
        $this->get('/project-report/director-test-project/updates/'.$published->id)->assertOk()->assertSee('Published report detail');
        $this->get('/admin/projects')->assertRedirect();
    }

    public function test_secure_report_requires_active_unexpired_token(): void
    {
        $project = $this->project();
        $token = Str::random(64);
        $links = app(ProjectReportLinkService::class);
        ProjectAccessLink::create(['project_id' => $project->id, 'token_hash' => $links->fingerprint($token), 'is_active' => true]);
        config(['project-reporting.secure_url' => true]);

        $this->get('/project-report/'.$token)->assertOk()->assertSee('Director Test Project');
        $this->get('/project-report/not-a-valid-token')->assertNotFound();
    }

    public function test_archived_project_is_not_available_to_directors(): void
    {
        $project = $this->project();
        $project->update(['status' => 'archived']);
        config(['project-reporting.secure_url' => false]);
        $this->get('/project-report/director-test-project')->assertNotFound();
    }
}
