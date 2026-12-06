<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('project_activities', function (Blueprint $table) {
            $table->unique(['project_id', 'id'], 'project_activities_project_id_id_unique');
        });

        Schema::create('project_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_progress_id')->nullable();
            $table->foreignId('project_activity_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 180);
            $table->longText('body');
            $table->string('update_type', 30)->default('progress');
            $table->decimal('proposed_completion', 5, 2)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('progress_applied_at')->nullable();
            $table->timestamps();
            $table->index(['project_id', 'status', 'created_at']);
            $table->foreign(['project_id', 'project_progress_id'], 'project_updates_project_category_fk')
                ->references(['project_id', 'id'])->on('project_progress')->restrictOnDelete();
            $table->foreign(['project_id', 'project_activity_id'], 'project_updates_project_activity_fk')
                ->references(['project_id', 'id'])->on('project_activities')->restrictOnDelete();
        });

        Schema::create('project_update_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_update_id')->constrained('project_updates')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_name');
            $table->string('disk', 40)->default('local');
            $table->string('path');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_progress_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_activity_id')->constrained('project_activities')->restrictOnDelete();
            $table->foreignId('project_update_id')->unique()->constrained('project_updates')->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('previous_completion', 5, 2);
            $table->decimal('new_completion', 5, 2);
            $table->timestamp('applied_at');
            $table->timestamps();
            $table->index(['project_id', 'project_activity_id', 'applied_at']);
        });

        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_update_id')->constrained('project_updates')->cascadeOnDelete();
            $table->string('event', 50)->default('update_published');
            $table->string('recipient', 255);
            $table->string('status', 20)->default('pending');
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamps();
            $table->unique(['project_update_id', 'event']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('activity_progress_histories');
        Schema::dropIfExists('project_update_attachments');
        Schema::dropIfExists('project_updates');
        Schema::table('project_activities', function (Blueprint $table) {
            $table->dropUnique('project_activities_project_id_id_unique');
        });
    }
};
