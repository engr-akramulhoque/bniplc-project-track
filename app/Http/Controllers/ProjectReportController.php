<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectAccessLink;
use App\Models\ProjectUpdate;
use App\Models\ProjectUpdateAttachment;
use App\Services\ProjectReportLinkService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectReportController extends Controller
{
    public function showBySlug(string $slug, ProjectReportLinkService $links): View
    {
        if (config('project-reporting.secure_url')) return $this->renderReport($this->projectFromToken($slug, $links));
        return $this->renderReport(Project::where('slug', $slug)->where('status', '!=', 'archived')->firstOrFail());
    }
    public function showByToken(string $token, ProjectReportLinkService $links): View
    {
        abort_unless(config('project-reporting.secure_url'), 404);
        return $this->renderReport($this->projectFromToken($token, $links));
    }
    public function archiveBySlug(string $slug, ProjectReportLinkService $links): View
    {
        if (config('project-reporting.secure_url')) return $this->renderArchive($this->projectFromToken($slug, $links));
        return $this->renderArchive(Project::where('slug', $slug)->where('status', '!=', 'archived')->firstOrFail());
    }
    public function archiveByToken(string $token, ProjectReportLinkService $links): View
    {
        return $this->renderArchive($this->projectFromToken($token, $links));
    }
    public function updateBySlug(string $slug, ProjectUpdate $update, ProjectReportLinkService $links): View
    {
        $project = config('project-reporting.secure_url')
            ? $this->projectFromToken($slug, $links)
            : Project::where('slug', $slug)->where('status', '!=', 'archived')->firstOrFail();
        abort_unless($update->project_id === $project->id && $update->status === 'published', 404);
        return $this->renderUpdate($project, $update);
    }
    public function updateByToken(string $token, ProjectUpdate $update, ProjectReportLinkService $links): View
    {
        $project = $this->projectFromToken($token, $links);
        abort_unless($update->project_id === $project->id && $update->status === 'published', 404);
        return $this->renderUpdate($project, $update);
    }
    public function attachmentBySlug(string $slug, ProjectUpdateAttachment $attachment, ProjectReportLinkService $links): StreamedResponse
    {
        $project = config('project-reporting.secure_url')
            ? $this->projectFromToken($slug, $links)
            : Project::where('slug', $slug)->where('status', '!=', 'archived')->firstOrFail();
        return $this->download($project, $attachment);
    }
    public function attachmentByToken(string $token, ProjectUpdateAttachment $attachment, ProjectReportLinkService $links): StreamedResponse
    {
        return $this->download($this->projectFromToken($token, $links), $attachment);
    }
    private function projectFromToken(string $token, ProjectReportLinkService $links): Project
    {
        abort_unless(config('project-reporting.secure_url'), 404);
        $link = ProjectAccessLink::with('project')->where('token_hash', $links->fingerprint($token))->where('is_active', true)->first();
        abort_unless($link && (!$link->expires_at || $link->expires_at->isFuture()) && $link->project && $link->project->status !== 'archived', 404);
        $link->forceFill(['last_accessed_at' => now()])->save();
        return $link->project;
    }
    private function renderReport(Project $project): View
    {
        $project->load(['categories' => fn($q) => $q->where('is_active', true), 'categories.activities' => fn($q) => $q->where('is_active', true), 'milestones' => fn($q) => $q->where('is_active', true)]);
        $updates = $project->updates()->where('status', 'published')->with('attachments')->limit(5)->get();
        return view('reports.show', compact('project', 'updates'));
    }
    private function renderArchive(Project $project): View
    {
        $updates = $project->updates()->where('status', 'published')->with('attachments')->paginate(15);
        return view('reports.archive', compact('project', 'updates'));
    }
    private function renderUpdate(Project $project, ProjectUpdate $update): View
    {
        $update->load(['category', 'activity', 'attachments']);
        return view('reports.update', compact('project', 'update'));
    }

    private function download(Project $project, ProjectUpdateAttachment $attachment): StreamedResponse
    {
        $attachment->load('projectUpdate');

        $update = $attachment->projectUpdate;

        abort_unless(
            $update &&
                (int) $update->project_id === (int) $project->id &&
                $update->status === 'published',
            404
        );

        abort_unless(
            Storage::disk($attachment->disk)->exists($attachment->path),
            404
        );

        return Storage::disk($attachment->disk)->download(
            $attachment->path,
            $attachment->original_name
        );
    }
}
