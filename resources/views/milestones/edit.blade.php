<x-app-layout>
    <x-slot name="header">Edit milestone</x-slot>
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4"><div><div class="text-secondary small">{{ $project->code }} · {{ $milestone->code }}</div><h1 class="h4 fw-bold mb-1">Edit milestone</h1></div><a href="{{ route('projects.milestones.show', [$project, $milestone]) }}" class="btn btn-light border">Back to milestone</a></div>
    <div class="card section-card"><form method="POST" action="{{ route('projects.milestones.update', [$project, $milestone]) }}">@csrf @method('PUT') @include('milestones._form')<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('projects.milestones.show', [$project, $milestone]) }}" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Save changes</button></div></form></div>
</x-app-layout>
