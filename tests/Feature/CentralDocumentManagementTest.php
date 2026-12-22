<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CentralDocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
    }

    private function projectFor(User $manager, string $suffix): Project
    {
        return Project::create([
            'code' => 'BNI-PRJ-'.$suffix, 'reference_number' => 'BNI/PRJ/'.$suffix,
            'name' => 'Document Project '.$suffix, 'status' => 'active',
            'project_manager_id' => $manager->id, 'created_by' => $manager->id,
        ]);
    }

    public function test_project_manager_can_upload_multiple_private_documents_and_view_register(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager, 'DOC001');

        $this->actingAs($manager)->post(route('documents.store', ['project', $project->id]), [
            'category' => 'Contract', 'description' => 'Approved project records',
            'files' => [UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'), UploadedFile::fake()->image('site.png')],
        ])->assertSessionHasNoErrors();

        $this->assertCount(2, $project->centralDocuments()->get());
        $document = $project->centralDocuments()->firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);
        $this->assertDatabaseHas('document_activities', ['document_id' => $document->id, 'action' => 'uploaded']);
        $this->actingAs($manager)->get(route('documents.index'))->assertOk()->assertSee('Central Document Register');
    }

    public function test_document_preview_and_download_are_authenticated_and_logged(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager, 'DOC002');
        $path = UploadedFile::fake()->create('brief.pdf', 30, 'application/pdf')->store('projecttrack/documents', 'local');
        $document = Document::create([
            'document_group' => (string) \Illuminate\Support\Str::uuid(), 'version_number' => 1, 'is_current' => true,
            'documentable_type' => Project::class, 'documentable_id' => $project->id, 'uploaded_by' => $manager->id,
            'original_name' => 'brief.pdf', 'stored_name' => basename($path), 'file_path' => $path,
            'disk' => 'local', 'mime_type' => 'application/pdf', 'file_size' => 100,
        ]);

        $this->actingAs($manager)->get(route('documents.preview', $document))->assertOk();
        $this->actingAs($manager)->get(route('documents.download', $document))->assertOk();
        $this->assertDatabaseHas('document_activities', ['document_id' => $document->id, 'action' => 'previewed']);
        $this->assertDatabaseHas('document_activities', ['document_id' => $document->id, 'action' => 'downloaded']);
    }

    public function test_new_version_preserves_previous_version_and_marks_latest_current(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('project-manager');
        $project = $this->projectFor($manager, 'DOC003');
        $path = UploadedFile::fake()->create('spec-v1.pdf', 20, 'application/pdf')->store('projecttrack/documents', 'local');
        $first = Document::create([
            'document_group' => (string) \Illuminate\Support\Str::uuid(), 'version_number' => 1, 'is_current' => true,
            'documentable_type' => Project::class, 'documentable_id' => $project->id, 'uploaded_by' => $manager->id,
            'original_name' => 'spec-v1.pdf', 'stored_name' => basename($path), 'file_path' => $path,
            'disk' => 'local', 'mime_type' => 'application/pdf', 'file_size' => 100,
        ]);

        $this->actingAs($manager)->post(route('documents.store', ['project', $project->id]), [
            'version_of' => $first->id, 'files' => [UploadedFile::fake()->create('spec-v2.pdf', 25, 'application/pdf')],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('documents', ['id' => $first->id, 'version_number' => 1, 'is_current' => 0]);
        $this->assertDatabaseHas('documents', ['document_group' => $first->document_group, 'version_number' => 2, 'is_current' => 1]);
        $this->actingAs($manager)->get(route('documents.history', $first))->assertOk()->assertSee('Upload a new version');
    }

    public function test_user_cannot_access_documents_for_an_unrelated_project(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('project-manager');
        $outsider = User::factory()->create();
        $outsider->assignRole('employee');
        $project = $this->projectFor($owner, 'DOC004');
        $path = UploadedFile::fake()->create('private.pdf', 10, 'application/pdf')->store('projecttrack/documents', 'local');
        $document = Document::create([
            'document_group' => (string) \Illuminate\Support\Str::uuid(), 'version_number' => 1, 'is_current' => true,
            'documentable_type' => Project::class, 'documentable_id' => $project->id, 'uploaded_by' => $owner->id,
            'original_name' => 'private.pdf', 'stored_name' => basename($path), 'file_path' => $path,
            'disk' => 'local', 'mime_type' => 'application/pdf', 'file_size' => 100,
        ]);
        $this->actingAs($outsider)->get(route('documents.download', $document))->assertForbidden();
    }
}
