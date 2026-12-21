<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->boolean('is_confidential')->default(false)->index()->after('status');
        });

        Schema::table('daily_reports', function (Blueprint $table): void {
            $table->boolean('is_public')->default(false)->index()->after('photograph_path');
        });

        // Move existing project cover images out of the public web root.
        DB::table('projects')->whereNotNull('cover_image_path')->orderBy('id')->get(['id', 'cover_image_path'])->each(function ($project): void {
            $path = $project->cover_image_path;
            if (Storage::disk('public')->exists($path)) {
                $copied = Storage::disk('local')->put($path, Storage::disk('public')->get($path));
                if (!$copied || !Storage::disk('local')->exists($path)) {
                    throw new RuntimeException('Unable to move a project cover image into private storage: '.$path);
                }
                Storage::disk('public')->delete($path);
            }
        });

        // Legacy project and milestone attachments were stored on the public disk.
        // Move them to private local storage without changing their registry paths.
        foreach (['project_documents', 'milestone_documents'] as $table) {
            DB::table($table)->whereNotNull('file_path')->orderBy('id')->get(['file_path'])->each(function ($document): void {
                $path = $document->file_path;
                if (Storage::disk('public')->exists($path)) {
                    $copied = Storage::disk('local')->put($path, Storage::disk('public')->get($path));
                    if (!$copied || !Storage::disk('local')->exists($path)) {
                        throw new RuntimeException('Unable to move a legacy attachment into private storage: '.$path);
                    }
                    Storage::disk('public')->delete($path);
                }
            });
        }

        DB::table('projects')->orderBy('id')->get(['id', 'name', 'code'])->each(function ($project): void {
            $base = Str::slug($project->name) ?: 'project';
            $slug = $base;
            $suffix = 2;
            while (DB::table('projects')->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        });
    }

    public function down(): void
    {
        DB::table('projects')->whereNotNull('cover_image_path')->get(['cover_image_path'])->each(function ($project): void {
            $path = $project->cover_image_path;
            if (Storage::disk('local')->exists($path)) {
                $copied = Storage::disk('public')->put($path, Storage::disk('local')->get($path));
                if (!$copied || !Storage::disk('public')->exists($path)) {
                    throw new RuntimeException('Unable to restore a project cover image to public storage: '.$path);
                }
                Storage::disk('local')->delete($path);
            }
        });

        foreach (['project_documents', 'milestone_documents'] as $table) {
            DB::table($table)->whereNotNull('file_path')->get(['file_path'])->each(function ($document): void {
                $path = $document->file_path;
                if (Storage::disk('local')->exists($path)) {
                    $copied = Storage::disk('public')->put($path, Storage::disk('local')->get($path));
                    if (!$copied || !Storage::disk('public')->exists($path)) {
                        throw new RuntimeException('Unable to restore a legacy attachment to public storage: '.$path);
                    }
                    Storage::disk('local')->delete($path);
                }
            });
        }
        Schema::table('daily_reports', fn (Blueprint $table) => $table->dropColumn('is_public'));
        Schema::table('projects', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropIndex(['is_confidential']);
            $table->dropColumn(['slug', 'is_confidential']);
        });
    }
};
