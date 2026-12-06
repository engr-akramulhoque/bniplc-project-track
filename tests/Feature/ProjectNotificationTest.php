<?php

namespace Tests\Feature;

use App\Jobs\SendProjectUpdateNotification;
use App\Mail\ProjectUpdatePublished;
use App\Models\NotificationLog;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use App\Services\ProjectReportLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ProjectNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function project(): Project
    {
        return Project::create([
            'project_code' => 'BNI-MAIL-001', 'name' => 'Mail Test Project', 'slug' => 'mail-test-project',
            'location' => 'Dhaka', 'director_name' => 'Project Director', 'director_email' => 'director@example.com', 'status' => 'active',
        ]);
    }

    public function test_publishing_queues_one_notification_and_keeps_progress_publication_separate(): void
    {
        Queue::fake();
        $this->actingAs(User::factory()->create(['email_verified_at' => now()]));
        $project = $this->project();
        $update = $project->updates()->create([
            'created_by' => auth()->id(), 'title' => 'Site update', 'body' => 'Construction work is progressing.',
            'update_type' => 'announcement', 'status' => 'draft',
        ]);

        $this->post(route('admin.projects.updates.submit', [$project, $update]));
        $this->post(route('admin.projects.updates.publish', [$project, $update]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('project_updates', ['id' => $update->id, 'status' => 'published']);
        $this->assertDatabaseHas('notification_logs', ['project_update_id' => $update->id, 'status' => 'queued', 'recipient' => 'director@example.com']);
        Queue::assertPushed(SendProjectUpdateNotification::class, 1);

        $this->post(route('admin.projects.updates.publish', [$project, $update]))->assertSessionHasNoErrors();
        Queue::assertPushed(SendProjectUpdateNotification::class, 1);
        $this->assertDatabaseCount('notification_logs', 1);
    }

    public function test_notification_job_sends_email_and_records_attempt(): void
    {
        Mail::fake();
        $project = $this->project();
        $update = $project->updates()->create([
            'title' => 'Published update', 'body' => 'The site works continue.', 'update_type' => 'informational',
            'status' => 'published', 'published_at' => now(),
        ]);
        $log = NotificationLog::create([
            'project_update_id' => $update->id, 'event' => 'update_published',
            'recipient' => 'director@example.com', 'report_url' => 'https://example.com/project-report/mail-test-project',
            'status' => 'queued',
        ]);

        (new SendProjectUpdateNotification($log->id))->handle();

        $this->assertDatabaseHas('notification_logs', [
            'id' => $log->id, 'status' => 'sent', 'attempts' => 1,
        ]);
        $this->assertDatabaseHas('notification_attempts', [
            'notification_log_id' => $log->id, 'attempt_number' => 1, 'status' => 'sent',
        ]);
        Mail::assertSent(ProjectUpdatePublished::class, fn ($mail) => $mail->hasTo('director@example.com'));
    }

    public function test_failed_delivery_is_recorded_and_can_be_marked_for_retry(): void
    {
        $project = $this->project();
        $update = $project->updates()->create([
            'title' => 'Published update', 'body' => 'Details.', 'update_type' => 'informational',
            'status' => 'published', 'published_at' => now(),
        ]);
        $log = NotificationLog::create([
            'project_update_id' => $update->id, 'event' => 'update_published',
            'recipient' => 'not-an-email', 'report_url' => 'https://example.com/report', 'status' => 'queued',
        ]);
        $job = new SendProjectUpdateNotification($log->id);

        try {
            $job->handle();
            $this->fail('Expected invalid recipient to fail delivery.');
        } catch (\Throwable $exception) {
            $job->failed($exception);
        }

        $this->assertDatabaseHas('notification_logs', ['id' => $log->id, 'status' => 'failed', 'attempts' => 1]);
        $this->assertDatabaseHas('notification_attempts', ['notification_log_id' => $log->id, 'status' => 'failed']);
    }

    public function test_failed_notification_can_be_requeued_from_the_project_update(): void
    {
        Queue::fake();
        $user = User::factory()->create(['email_verified_at' => now()]);
        $this->actingAs($user);
        $project = $this->project();
        $update = $project->updates()->create([
            'created_by' => $user->id, 'title' => 'Retry update', 'body' => 'Retry notification.',
            'update_type' => 'announcement', 'status' => 'published', 'published_at' => now(),
        ]);
        $log = NotificationLog::create([
            'project_update_id' => $update->id, 'event' => 'update_published',
            'recipient' => 'director@example.com', 'report_url' => 'https://example.test/report', 'status' => 'failed',
        ]);

        $this->post(route('admin.projects.updates.notification.retry', [$project, $update]))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('notification_logs', ['id' => $log->id, 'status' => 'queued']);
        Queue::assertPushed(SendProjectUpdateNotification::class, 1);
    }

    public function test_secure_report_link_can_be_reconstructed_from_encrypted_token(): void
    {
        config(['project-reporting.secure_url' => true]);
        $project = $this->project();
        $links = app(ProjectReportLinkService::class);
        $generated = $links->rotate($project);

        $this->assertSame($generated['url'], $links->currentUrl($project->fresh()));
        $this->assertDatabaseHas('project_access_links', ['project_id' => $project->id]);
        $this->assertNotSame($generated['token'], $project->accessLink()->first()->token_encrypted);
    }
}
