<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code', 40)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('location');
            $table->text('description')->nullable();
            $table->string('director_name');
            $table->string('director_email');
            $table->date('start_date')->nullable();
            $table->date('expected_completion_date')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
