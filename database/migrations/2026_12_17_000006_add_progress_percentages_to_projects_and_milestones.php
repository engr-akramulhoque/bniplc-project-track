<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('projects', function(Blueprint $table){$table->decimal('progress_percentage',5,2)->default(0)->after('status');});
        Schema::table('milestones', function(Blueprint $table){$table->decimal('progress_percentage',5,2)->default(0)->after('status');});
    }
    public function down(): void {
        Schema::table('milestones',fn(Blueprint $table)=>$table->dropColumn('progress_percentage'));
        Schema::table('projects',fn(Blueprint $table)=>$table->dropColumn('progress_percentage'));
    }
};
