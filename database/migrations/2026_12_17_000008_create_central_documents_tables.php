<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('document_group')->index();
            $table->unsignedInteger('version_number')->default(1);
            $table->boolean('is_current')->default(true)->index();
            $table->morphs('documentable');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_name');
            $table->string('stored_name');
            $table->string('file_path');
            $table->string('disk')->default('local');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_hash', 64)->nullable()->index();
            $table->string('category', 60)->nullable()->index();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['document_group', 'version_number']);
        });

        Schema::create('document_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->uuid('document_group')->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['document_group', 'created_at']);
        });


        // Import existing project, milestone and daily-report attachments into the unified register.
        $legacy = [
            'project_documents' => ['owner' => 'project_id', 'type' => App\Models\Project::class, 'disk' => 'public'],
            'milestone_documents' => ['owner' => 'milestone_id', 'type' => App\Models\Milestone::class, 'disk' => 'public'],
            'daily_report_documents' => ['owner' => 'daily_report_id', 'type' => App\Models\DailyReport::class, 'disk' => 'local'],
        ];
        foreach ($legacy as $table => $mapping) {
            if (!Schema::hasTable($table)) continue;
            DB::table($table)->orderBy('id')->chunk(200, function ($rows) use ($mapping) {
                foreach ($rows as $row) {
                    $group = (string) Str::uuid();
                    $now = now();
                    DB::table('documents')->insert([
                        'document_group' => $group, 'version_number' => 1, 'is_current' => true,
                        'documentable_type' => $mapping['type'], 'documentable_id' => $row->{$mapping['owner']},
                        'uploaded_by' => $row->uploaded_by, 'original_name' => $row->original_name,
                        'stored_name' => basename($row->file_path), 'file_path' => $row->file_path,
                        'disk' => $mapping['disk'], 'mime_type' => $row->mime_type, 'file_size' => $row->file_size,
                        'category' => 'Migrated attachment', 'metadata' => json_encode(['migrated_from' => 'legacy_attachment_table']),
                        'created_at' => $row->created_at ?? $now, 'updated_at' => $row->updated_at ?? $now,
                    ]);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_activities');
        Schema::dropIfExists('documents');
    }
};
