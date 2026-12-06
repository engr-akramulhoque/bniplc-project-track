<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('notification_logs', function (Blueprint $table) {
            $table->text('report_url')->nullable()->after('recipient');
            $table->timestamp('queued_at')->nullable()->after('dispatched_at');
            $table->timestamp('last_attempt_at')->nullable()->after('queued_at');
            $table->timestamp('failed_at')->nullable()->after('last_attempt_at');
        });

        Schema::table('project_access_links', function (Blueprint $table) {
            $table->longText('token_encrypted')->nullable()->after('token_hash');
        });
    }

    public function down(): void
    {
        Schema::table('project_access_links', function (Blueprint $table) {
            $table->dropColumn('token_encrypted');
        });
        Schema::table('notification_logs', function (Blueprint $table) {
            $table->dropColumn(['report_url', 'queued_at', 'last_attempt_at', 'failed_at']);
        });
    }
};
