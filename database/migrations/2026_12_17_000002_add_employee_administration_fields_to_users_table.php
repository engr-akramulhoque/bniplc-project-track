<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id', 50)->nullable()->unique()->after('id');
            $table->string('phone', 40)->nullable()->after('email');
            $table->string('designation')->nullable()->after('phone');
            $table->foreignId('department_id')->nullable()->after('designation')->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true)->index()->after('department_id');
            $table->timestamp('last_login_at')->nullable()->after('email_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropUnique(['employee_id']);
            $table->dropColumn(['employee_id', 'phone', 'designation', 'is_active', 'last_login_at']);
        });
    }
};
