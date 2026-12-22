<?php

namespace App\Http\Controllers\Documents;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentActivity;
use App\Models\Project;
use App\Models\Milestone;
use App\Models\Update;
use App\Models\DailyReport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    private const TYPES = [
        'project' => Project::class,
        'milestone' => Milestone::class,
        'update' => Update::class,
        'daily-report' => DailyReport::class,
    ];

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('documents.view') || $request->user()->can('documents.manage'), 403);
        $query = Document::query()->current()->with(['uploader:id,name', 'documentable']);
        $query->where(function ($scope) use ($request) {
            foreach (self::TYPES as $type => $class) {
                $scope->orWhere(function ($q) use ($type, $class, $request) {
                    $q->where('documentable_type', $class)->whereHasMorph('documentable', [$class], function ($owner) use ($request, $type) {
                        $this->applyOwnerVisibility($owner, $type, $request->user());
                    });
                });
            }
        });
        $query->when($request->filled('q'), fn ($q) => $q->where(fn ($s) => $s->where('original_name', 'like', '%'.$request->q.'%')->orWhere('description', 'like', '%'.$request->q.'%')->orWhere('category', 'like', '%'.$request->q.'%')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('type') && isset(self::TYPES[$request->type]), fn ($q) => $q->where('documentable_type', self::TYPES[$request->type]));
        return view('documents.index', ['documents' => $query->latest()->paginate(25)->withQueryString()]);
    }

    public function store(Request $request, string $type, int $id)
    {
        $owner = $this->owner($type, $id);
        $this->authorizeOwner($request, $owner, 'view');
        abort_unless($request->user()->can('documents.upload') || $request->user()->can('documents.manage'), 403);
        $data = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['required', 'file', 'mimes:'.config('projecttrack.document.allowed_mimes', 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png,webp'), 'max:'.(int) config('projecttrack.document.max_upload_kb', 20480)],
            'category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'version_of' => ['nullable', 'integer', Rule::exists('documents', 'id')->whereNull('deleted_at')],
        ]);
        if (!empty($data['version_of'])) {
            $base = Document::findOrFail($data['version_of']);
            abort_unless($base->documentable_type === $owner::class && (int) $base->documentable_id === (int) $owner->getKey(), 422, 'Version must belong to the selected record.');
        }

        if (!empty($data['version_of'])) abort_if(count($request->file('files', [])) !== 1, 422, 'Upload exactly one file when creating a new version.');

        DB::transaction(function () use ($request, $data, $owner) {
            foreach ($request->file('files', []) as $file) {
                $base = !empty($data['version_of']) ? Document::findOrFail($data['version_of']) : null;
                $group = $base?->document_group ?? (string) Str::uuid();
                $version = $base ? ((int) Document::where('document_group', $group)->max('version_number') + 1) : 1;
                if ($base) Document::where('document_group', $group)->update(['is_current' => false]);
                $path = $file->store('projecttrack/documents/'.$group, 'local');
                $document = Document::create([
                    'document_group' => $group, 'version_number' => $version, 'is_current' => true,
                    'documentable_type' => $owner::class, 'documentable_id' => $owner->getKey(),
                    'uploaded_by' => $request->user()->id, 'original_name' => $file->getClientOriginalName(),
                    'stored_name' => basename($path), 'file_path' => $path, 'disk' => 'local',
                    'mime_type' => $file->getMimeType(), 'file_size' => $file->getSize(),
                    'file_hash' => hash_file('sha256', $file->getRealPath()),
                    'category' => $data['category'] ?? null, 'description' => $data['description'] ?? null,
                    'metadata' => ['extension' => strtolower($file->getClientOriginalExtension())],
                ]);
                $this->activity($request, $document, $base ? 'version_uploaded' : 'uploaded', ['name' => $document->original_name, 'version' => $version, 'owner_type' => $owner::class, 'owner_id' => $owner->getKey()]);
            }
        });
        return back()->with('status', 'Document(s) uploaded securely.');
    }

    public function download(Request $request, Document $document): StreamedResponse
    {
        $this->authorizeDocument($request, $document);
        abort_unless(Storage::disk($document->disk)->exists($document->file_path), 404);
        $this->activity($request, $document, 'downloaded');
        app(\App\Services\AuditLogger::class)->record('document_downloaded', $document, [], [
            'file_name' => $document->original_name, 'version' => $document->version_number,
        ], 'Central document downloaded.');
        return Storage::disk($document->disk)->download($document->file_path, $document->original_name);
    }

    public function preview(Request $request, Document $document)
    {
        $this->authorizeDocument($request, $document);
        abort_unless($request->user()->can('documents.preview') || $request->user()->can('documents.manage'), 403);
        abort_unless(Storage::disk($document->disk)->exists($document->file_path), 404);
        $allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp', 'text/plain'];
        abort_unless(in_array($document->mime_type, $allowed, true), 415, 'Preview is not available for this file type. Download the file instead.');
        $this->activity($request, $document, 'previewed');
        app(\App\Services\AuditLogger::class)->record('document_previewed', $document, [], ['file_name' => $document->original_name], 'Central document previewed.');
        return Storage::disk($document->disk)->response($document->file_path, $document->original_name, [
            'Content-Type' => $document->mime_type, 'Content-Disposition' => 'inline; filename="'.addslashes($document->original_name).'"',
            'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]);
    }

    public function destroy(Request $request, Document $document)
    {
        $this->authorizeDocument($request, $document);
        abort_unless($request->user()->can('documents.delete') || $request->user()->can('documents.manage'), 403);
        $this->activity($request, $document, 'deleted', ['name' => $document->original_name, 'version' => $document->version_number]);
        // Keep the private blob in place: legacy attachment records may still reference it.
        $group = $document->document_group;
        $document->delete();
        $replacement = Document::where('document_group', $group)->orderByDesc('version_number')->first();
        if ($replacement) $replacement->update(['is_current' => true]);
        return back()->with('status', 'Document version deleted.');
    }

    public function history(Request $request, Document $document): View
    {
        $this->authorizeDocument($request, $document);
        $versions = Document::with('uploader:id,name')->where('document_group', $document->document_group)->orderByDesc('version_number')->get();
        $activities = DocumentActivity::with('user:id,name')->where('document_group', $document->document_group)->latest()->get();
        return view('documents.history', compact('document', 'versions', 'activities'));
    }

    private function owner(string $type, int $id): Model
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        $class = self::TYPES[$type];
        return $class::query()->findOrFail($id);
    }

    private function authorizeOwner(Request $request, Model $owner, string $ability): void
    {
        $policy = match (true) {
            $owner instanceof Project => 'view',
            $owner instanceof Milestone => 'view',
            $owner instanceof Update => 'view',
            $owner instanceof DailyReport => 'view',
            default => abort(404),
        };
        Gate::forUser($request->user())->authorize($policy, $owner);
    }

    private function authorizeDocument(Request $request, Document $document): void
    {
        $owner = $document->documentable;
        abort_unless($owner instanceof Model, 404);
        $this->authorizeOwner($request, $owner, 'view');
        abort_unless($request->user()->can('documents.view') || $request->user()->can('documents.manage'), 403);
    }

    private function applyOwnerVisibility($query, string $type, $user): void
    {
        if ($type === 'project') {
            if ($user->hasAnyRole(['super-admin', 'system-admin', 'director']) || $user->can('projects.manage')) return;
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)->orWhere('created_by', $user->id)->orWhereHas('teamMembers', fn ($team) => $team->where('users.id', $user->id))
                    ->orWhereHas('milestones', fn ($m) => $m->where('responsible_user_id', $user->id)->orWhereHas('updates', fn ($u) => $u->where('responsible_user_id', $user->id)->orWhere('created_by', $user->id)));
                if ($user->hasRole('department-head') && $user->department_id) $q->orWhere('department_id', $user->department_id);
            });
        } elseif ($type === 'milestone') {
            $query->whereHas('project', fn ($p) => $this->applyOwnerVisibility($p, 'project', $user));
        } elseif ($type === 'update') {
            $query->whereHas('project', fn ($p) => $this->applyOwnerVisibility($p, 'project', $user));
        } else {
            $query->whereHas('project', fn ($p) => $this->applyOwnerVisibility($p, 'project', $user));
        }
    }

    private function activity(Request $request, Document $document, string $action, array $properties = []): void
    {
        DocumentActivity::create(['document_id' => $document->id, 'document_group' => $document->document_group, 'user_id' => $request->user()->id, 'action' => $action, 'properties' => $properties ?: null, 'ip_address' => $request->ip()]);
    }
}
