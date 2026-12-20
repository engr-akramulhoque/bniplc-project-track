<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('milestone_id')->constrained()->cascadeOnDelete();
            $table->string('reference_number', 60)->unique();
            $table->string('title');
            $table->longText('details')->nullable();
            $table->date('report_date')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('draft')->index();
            $table->decimal('progress_percentage', 5, 2)->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['project_id', 'milestone_id', 'status']);
            $table->index(['responsible_user_id', 'status']);
        });
        Schema::create('update_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('update_id')->constrained('updates')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->decimal('from_percentage', 5, 2)->default(0);
            $table->decimal('to_percentage', 5, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['update_id', 'created_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('update_status_histories');
        Schema::dropIfExists('updates');
    }
};
