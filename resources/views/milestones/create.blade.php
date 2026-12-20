<x-app-layout>
    <x-slot name="header">Create milestone</x-slot>
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4"><div><div class="text-secondary small">{{ $project->code }} · {{ $project->name }}</div><h1 class="h4 fw-bold mb-1">Create milestone</h1><p class="text-secondary small mb-0">Add a deliverable or checkpoint under this project.</p></div><a href="{{ route('projects.show', $project) }}" class="btn btn-light border">Back to project</a></div>
    <div class="card section-card"><form method="POST" action="{{ route('projects.milestones.store', $project) }}">@csrf @include('milestones._form')<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('projects.show', $project) }}" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Create milestone</button></div></form></div>
</x-app-layout>
