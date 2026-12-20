<?php
namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectDocumentController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('view', $project);
        abort_unless($request->user()->can('documents.upload') || $request->user()->can('documents.manage'), 403);
        $request->validate(['document' => ['required','file','max:'.(int) config('projecttrack.document.max_upload_kb',20480),'mimes:'.config('projecttrack.document.allowed_mimes','pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png')]]);
        $file = $request->file('document');
        $path = $file->store('projects/'.$project->id.'/documents', 'public');
        $document = $project->documents()->create([
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
        $project->logActivity('document_uploaded', 'Document uploaded: '.$document->original_name);
        return back()->with('status', 'Project document uploaded.');
    }

    public function download(Request $request, Project $project, ProjectDocument $document): StreamedResponse
    {
        $this->authorize('view', $project);
        abort_unless($document->project_id === $project->id, 404);
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);
        app(\App\Services\AuditLogger::class)->record('document_downloaded', $document, [], ['file_name' => $document->original_name], 'Project document downloaded.');
        return Storage::disk('public')->download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, Project $project, ProjectDocument $document): RedirectResponse
    {
        $this->authorize('view', $project);
        abort_unless($document->project_id === $project->id, 404);
        abort_unless($request->user()->can('documents.delete') || $request->user()->can('documents.manage'), 403);
        Storage::disk('public')->delete($document->file_path);
        $name = $document->original_name;
        $document->delete();
        $project->logActivity('document_deleted', 'Document deleted: '.$name);
        return back()->with('status', 'Project document deleted.');
    }
}
