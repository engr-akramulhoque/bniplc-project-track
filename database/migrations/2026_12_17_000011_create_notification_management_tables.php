<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->json('event_settings')->nullable();
            $table->json('director_emails')->nullable();
            $table->json('cc_emails')->nullable();
            $table->timestamps();
        });
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('email_enabled')->default(true);
            $table->boolean('in_app_enabled')->default(true);
            $table->timestamps();
        });
        Schema::create('notification_email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_key', 100)->nullable()->index();
            $table->string('notification_type', 255)->nullable();
            $table->uuid('notification_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient_email')->index();
            $table->json('cc_emails')->nullable();
            $table->string('subject')->nullable();
            $table->string('status', 30)->default('queued')->index();
            $table->unsignedInteger('attempts')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_email_logs');
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('notification_settings');
    }
};
