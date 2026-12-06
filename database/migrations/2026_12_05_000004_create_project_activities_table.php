<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_progress', function (Blueprint $table) {
            $table->unique(['project_id', 'id'], 'project_progress_project_id_id_unique');
        });

        Schema::create('project_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('project_progress_id');
            $table->foreign(['project_id', 'project_progress_id'], 'project_activities_project_category_fk')
                ->references(['project_id', 'id'])->on('project_progress')->cascadeOnDelete();
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->decimal('weight', 5, 2)->default(0);
            $table->decimal('completion_percentage', 5, 2)->default(0);
            $table->string('status', 20)->default('not_started');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(['project_progress_id', 'name']);
            $table->index(['project_id', 'project_progress_id', 'is_active', 'sort_order'], 'project_activities_scope_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_activities');
        Schema::table('project_progress', function (Blueprint $table) {
            $table->dropUnique('project_progress_project_id_id_unique');
        });
    }
};
