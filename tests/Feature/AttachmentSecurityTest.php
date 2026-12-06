<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttachmentSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_attachment_is_stored_privately_and_downloadable_only_for_its_own_project_update(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['email_verified_at' => now()]);
        $this->actingAs($user);
        $project = Project::create([
            'project_code' => 'BNI-FILE-001', 'name' => 'File Project', 'slug' => 'file-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ]);

        $this->post(route('admin.projects.updates.store', $project), [
            'title' => 'Document update', 'body' => 'Supporting document attached.',
            'update_type' => 'informational', 'attachments' => [UploadedFile::fake()->create('progress.pdf', 100, 'application/pdf')],
        ])->assertRedirect();

        $update = ProjectUpdate::where('project_id', $project->id)->firstOrFail();
        $attachment = $update->attachments()->firstOrFail();
        Storage::disk('local')->assertExists($attachment->path);

        $this->get(route('admin.projects.updates.attachments.download', [$project, $update, $attachment->id]))->assertOk();

        $other = Project::create([
            'project_code' => 'BNI-FILE-002', 'name' => 'Other Project', 'slug' => 'other-file-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ]);
        $this->get(route('admin.projects.updates.attachments.download', [$other, $update, $attachment->id]))->assertNotFound();
    }

    public function test_director_cannot_download_attachment_for_unpublished_update(): void
    {
        Storage::fake('local');
        $project = Project::create([
            'project_code' => 'BNI-FILE-003', 'name' => 'Private File Project', 'slug' => 'private-file-project',
            'location' => 'Dhaka', 'director_name' => 'Director', 'director_email' => 'director@example.test', 'status' => 'active',
        ]);
        $update = $project->updates()->create(['title' => 'Draft', 'body' => 'Not public', 'update_type' => 'informational', 'status' => 'draft']);
        $path = 'project-updates/'.$project->id.'/'.$update->id.'/private.pdf';
        Storage::disk('local')->put($path, 'private');
        $attachment = $update->attachments()->create(['original_name' => 'private.pdf', 'disk' => 'local', 'path' => $path, 'mime_type' => 'application/pdf', 'size_bytes' => 7]);

        config(['project-reporting.secure_url' => false]);
        $this->get('/project-report/'.$project->slug.'/attachments/'.$attachment->id)->assertNotFound();
    }
}
