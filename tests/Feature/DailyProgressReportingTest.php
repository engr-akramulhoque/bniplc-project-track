<?php

namespace Tests\Feature;

use App\Models\DailyReport;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;
use App\Models\Update;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DailyProgressReportingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
    }

    private function fixture(): array
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = Project::create([
            'code' => 'BNI-PRJ-'.strtoupper(bin2hex(random_bytes(3))),
            'reference_number' => 'BNI/PRJ/'.strtoupper(bin2hex(random_bytes(4))),
            'name' => 'Daily Report Project', 'status' => 'active',
            'project_manager_id' => $manager->id, 'created_by' => $manager->id,
        ]);
        $milestone = $project->milestones()->create([
            'code' => 'BNI-MST-'.strtoupper(bin2hex(random_bytes(3))),
            'name' => 'Daily Report Milestone', 'status' => 'in_progress', 'created_by' => $manager->id,
        ]);
        $update = Update::create([
            'project_id' => $project->id, 'milestone_id' => $milestone->id,
            'reference_number' => 'BNI-UPD-'.strtoupper(bin2hex(random_bytes(3))),
            'title' => 'Daily linked update', 'status' => 'processing', 'progress_percentage' => '50.00', 'created_by' => $manager->id,
        ]);
        return [$manager, $project, $milestone, $update];
    }

    public function test_daily_report_can_be_created_with_project_milestone_update_and_attachments(): void
    {
        [$manager, $project, $milestone, $update] = $this->fixture();
        $response = $this->actingAs($manager)->post(route('daily-reports.store'), [
            'project_id' => $project->id, 'milestone_id' => $milestone->id, 'update_id' => $update->id,
            'report_date' => today()->format('Y-m-d'), 'description' => 'Site inspection completed and materials delivered.',
            'photograph' => UploadedFile::fake()->image('site.jpg'),
            'documents' => [UploadedFile::fake()->create('inspection.pdf', 120, 'application/pdf')],
        ]);
        $report = DailyReport::firstOrFail();
        $response->assertRedirect(route('daily-reports.show', $report));
        $this->assertStringStartsWith('BNI-DPR-'.now()->format('Y').'-', $report->reference_number);
        $this->assertDatabaseHas('daily_report_documents', ['daily_report_id' => $report->id, 'original_name' => 'inspection.pdf']);
        $this->assertDatabaseHas('daily_report_histories', ['daily_report_id' => $report->id, 'action' => 'created']);
        Storage::disk('local')->assertExists($report->photograph_path);
    }

    public function test_daily_report_rejects_milestone_or_update_from_another_project(): void
    {
        [$manager, $project, $milestone, $update] = $this->fixture();
        $other = Project::create([
            'code' => 'BNI-PRJ-OTHER', 'reference_number' => 'BNI/PRJ/OTHER',
            'name' => 'Other Project', 'status' => 'active', 'project_manager_id' => $manager->id, 'created_by' => $manager->id,
        ]);
        $this->actingAs($manager)->post(route('daily-reports.store'), [
            'project_id' => $other->id, 'milestone_id' => $milestone->id,
            'report_date' => today()->format('Y-m-d'), 'description' => 'Invalid association',
        ])->assertStatus(422);
    }

    public function test_daily_report_filters_and_csv_export_work(): void
    {
        [$manager, $project, $milestone] = $this->fixture();
        $report = DailyReport::create([
            'reference_number' => 'BNI-DPR-TEST01', 'project_id' => $project->id,
            'milestone_id' => $milestone->id, 'report_date' => today(),
            'description' => 'Foundation work inspected', 'created_by' => $manager->id,
        ]);
        $this->actingAs($manager)->get(route('daily-reports.index', ['project_id' => $project->id, 'milestone_id' => $milestone->id]))
            ->assertOk()->assertSee($report->reference_number)->assertSee('Foundation work inspected');
        $this->actingAs($manager)->get(route('daily-reports.export', ['project_id' => $project->id]))
            ->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_daily_report_edit_records_history_and_archive_is_soft_delete(): void
    {
        [$manager, $project, $milestone] = $this->fixture();
        $report = DailyReport::create([
            'reference_number' => 'BNI-DPR-TEST02', 'project_id' => $project->id,
            'milestone_id' => $milestone->id, 'report_date' => today(),
            'description' => 'Initial description', 'created_by' => $manager->id,
        ]);
        $this->actingAs($manager)->put(route('daily-reports.update', $report), [
            'project_id' => $project->id, 'milestone_id' => $milestone->id,
            'report_date' => today()->format('Y-m-d'), 'description' => 'Revised daily description',
        ])->assertRedirect(route('daily-reports.show', $report));
        $this->assertSame('Revised daily description', $report->fresh()->description);
        $this->assertDatabaseHas('daily_report_histories', ['daily_report_id' => $report->id, 'action' => 'updated']);
        $this->actingAs($manager)->delete(route('daily-reports.destroy', $report))->assertRedirect(route('daily-reports.index'));
        $this->assertSoftDeleted('daily_reports', ['id' => $report->id]);
    }
}
