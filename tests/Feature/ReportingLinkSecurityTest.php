<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectAccessLink;
use App\Services\ProjectReportLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportingLinkSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Project
    {
        return Project::create([
            'project_code' => 'BNI-LINK-001', 'name' => 'Secure Link Project', 'slug' => 'secure-link-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ]);
    }

    public function test_rotating_secure_link_invalidates_the_previous_token(): void
    {
        config(['project-reporting.secure_url' => true]);
        $project = $this->project();
        $service = app(ProjectReportLinkService::class);
        $first = $service->rotate($project);
        $second = $service->rotate($project->fresh());

        $this->assertNotSame($first['token'], $second['token']);
        $this->get('/project-report/'.$first['token'])->assertNotFound();
        $this->get('/project-report/'.$second['token'])->assertOk()->assertSee('Secure Link Project');
        $this->assertDatabaseCount('project_access_links', 1);
    }

    public function test_expired_and_revoked_secure_links_are_rejected(): void
    {
        config(['project-reporting.secure_url' => true]);
        $project = $this->project();
        $service = app(ProjectReportLinkService::class);
        $token = Str::random(64);
        $link = ProjectAccessLink::create([
            'project_id' => $project->id, 'token_hash' => $service->fingerprint($token),
            'is_active' => true, 'expires_at' => now()->subMinute(),
        ]);
        $this->get('/project-report/'.$token)->assertNotFound();

        $link->update(['expires_at' => null, 'is_active' => false]);
        $this->get('/project-report/'.$token)->assertNotFound();
    }
}
