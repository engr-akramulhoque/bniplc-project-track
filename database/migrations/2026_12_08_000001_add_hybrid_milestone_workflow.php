<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_milestones', function (Blueprint $table) {
            $table->string('milestone_type', 24)->default('standalone')->after('project_id')->index();
            $table->unsignedBigInteger('project_activity_id')->nullable()->after('milestone_type');
            $table->decimal('weight', 5, 2)->default(0)->after('target_date');
            $table->boolean('is_active')->default(true)->after('weight');
            $table->foreign(['project_id', 'project_activity_id'], 'project_milestones_project_activity_fk')
                ->references(['project_id', 'id'])->on('project_activities')->restrictOnDelete();
        });

        Schema::create('project_milestone_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_milestone_id')->constrained('project_milestones')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 180);
            $table->longText('body');
            $table->decimal('proposed_completion', 5, 2);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('progress_applied_at')->nullable();
            $table->timestamps();
            $table->index(['project_milestone_id', 'status', 'created_at'], 'milestone_updates_status_idx');
        });

        Schema::create('project_milestone_update_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_milestone_update_id')->constrained('project_milestone_updates')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_name');
            $table->string('disk', 40)->default('local');
            $table->string('path');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->timestamps();
        });

        Schema::create('milestone_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_milestone_update_id')->constrained('project_milestone_updates')->cascadeOnDelete();
            $table->string('event', 50);
            $table->string('recipient', 255);
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamps();
            $table->unique(['project_milestone_update_id', 'event'], 'milestone_notification_event_unique');
        });

        // Preserve pre-existing completed milestones as explicit legacy-approved history.
        // The note makes clear that the previous schema did not retain a reviewer record.
        DB::table('project_milestones')
            ->where(function ($query) {
                $query->where('status', 'completed')->orWhereNotNull('completed_at');
            })
            ->orderBy('id')
            ->get()
            ->each(function ($milestone): void {
                $appliedAt = $milestone->completed_at ?: $milestone->updated_at ?: now();
                DB::table('project_milestone_updates')->insert([
                    'project_milestone_id' => $milestone->id,
                    'created_by' => null,
                    'reviewed_by' => null,
                    'title' => 'Legacy completion (migrated)',
                    'body' => 'Migrated from the milestone completion status that existed before the approval workflow. The previous schema did not retain the original reviewer or approval evidence.',
                    'proposed_completion' => 100.00,
                    'status' => 'approved',
                    'submitted_at' => $appliedAt,
                    'reviewed_at' => $appliedAt,
                    'review_note' => 'Legacy completion preserved during workflow migration; no historical approval record was available.',
                    'progress_applied_at' => $appliedAt,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('milestone_notification_logs');
        Schema::dropIfExists('project_milestone_update_attachments');
        Schema::dropIfExists('project_milestone_updates');
        Schema::table('project_milestones', function (Blueprint $table) {
            $table->dropForeign('project_milestones_project_activity_fk');
            $table->dropColumn(['milestone_type', 'project_activity_id', 'weight', 'is_active']);
        });
    }
};
