<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('milestones', function (Blueprint $table) {
            $table->date('actual_completion_date')->nullable()->after('current_approved_deadline');
            $table->index('actual_completion_date');
        });

        Schema::create('deadline_extension_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('milestone_id')->constrained()->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('previous_deadline');
            $table->date('proposed_deadline');
            $table->text('reason');
            $table->string('status', 20)->default('pending')->index();
            $table->text('reviewer_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['milestone_id', 'status']);
            $table->index(['requested_by', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deadline_extension_requests');
        Schema::table('milestones', function (Blueprint $table) {
            $table->dropIndex(['actual_completion_date']);
            $table->dropColumn('actual_completion_date');
        });
    }
};
