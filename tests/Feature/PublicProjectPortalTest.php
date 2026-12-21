<?php

namespace Tests\Feature;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\Update;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProjectPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_is_available_without_authentication(): void
    {
        $this->get('/')->assertOk()->assertSee('Building Progress.')->assertSee('ProjectTrack');
    }

    public function test_public_project_page_shows_public_project_and_milestones(): void
    {
        $project = Project::create([
            'code' => 'BNI-PRJ-PUBLIC1', 'reference_number' => 'BNI/PRJ/PUBLIC/001',
            'name' => 'Public Infrastructure Project', 'slug' => 'public-infrastructure-project',
            'status' => 'active', 'progress_percentage' => 35,
        ]);
        Milestone::create([
            'project_id' => $project->id, 'code' => 'BNI-MS-PUBLIC1', 'name' => 'Foundation stage',
            'status' => 'in_progress', 'progress_percentage' => 35,
        ]);

        $this->get(route('public.projects.show', $project->slug))
            ->assertOk()->assertSee('Public Infrastructure Project')->assertSee('Foundation stage');
    }

    public function test_confidential_and_cancelled_projects_are_not_public(): void
    {
        $confidential = Project::create([
            'code' => 'BNI-PRJ-SECRET1', 'reference_number' => 'BNI/PRJ/SECRET/001',
            'name' => 'Confidential Project', 'slug' => 'confidential-project',
            'status' => 'active', 'is_confidential' => true,
        ]);
        $cancelled = Project::create([
            'code' => 'BNI-PRJ-CANCEL1', 'reference_number' => 'BNI/PRJ/CANCEL/001',
            'name' => 'Cancelled Project', 'slug' => 'cancelled-project', 'status' => 'cancelled',
        ]);

        $this->get(route('public.projects.show', $confidential->slug))->assertNotFound();
        $this->get(route('public.projects.show', $cancelled->slug))->assertNotFound();
    }

    public function test_demo_project_seeder_creates_seven_milestones_twenty_updates_and_fifty_percent_progress(): void
    {
        $this->seed(\Database\Seeders\BNIPLCProjectDemoSeeder::class);

        $project = Project::query()->where('code', 'BNI-TOWER-001')->firstOrFail();
        $this->assertSame(7, $project->milestones()->count());
        $this->assertSame(20, $project->updates()->count());
        $this->assertEquals(50.0, (float) $project->fresh()->progress_percentage);

        $this->get(route('public.projects.show', $project->slug))
            ->assertOk()
            ->assertSee('Overall progress at a glance')
            ->assertSee('Project Initiation & Planning')
            ->assertSee('Overall process');
    }

    public function test_only_reviewed_updates_are_public(): void
    {
        $project = Project::create([
            'code' => 'BNI-PRJ-UPDATES1', 'reference_number' => 'BNI/PRJ/UPDATES/001',
            'name' => 'Project With Updates', 'slug' => 'project-with-updates', 'status' => 'active',
        ]);
        $milestone = Milestone::create([
            'project_id' => $project->id, 'code' => 'BNI-MS-UPDATES1', 'name' => 'Implementation', 'status' => 'in_progress',
        ]);
        $draft = Update::create([
            'project_id' => $project->id, 'milestone_id' => $milestone->id,
            'reference_number' => 'BNI-UPD-DRAFT1', 'title' => 'Internal draft update', 'status' => 'draft',
        ]);
        $published = Update::create([
            'project_id' => $project->id, 'milestone_id' => $milestone->id,
            'reference_number' => 'BNI-UPD-PUBLIC1', 'title' => 'Verified progress update', 'status' => 'processing',
        ]);

        $this->get(route('public.updates.show', $draft))->assertNotFound();
        $this->get(route('public.updates.show', $published))->assertOk()->assertSee('Verified progress update');
    }
}
