<x-app-layout>
    <x-slot name="header">Request Deadline Extension</x-slot>
    <div class="container-fluid"><div class="card section-card mx-auto" style="max-width:850px">
        <div class="mb-3"><div class="small text-secondary">{{ $milestone->project->code }} · {{ $milestone->project->name }}</div><h1 class="h5 fw-bold">{{ $milestone->name }}</h1><div class="small text-secondary">Original deadline: {{ $milestone->original_deadline?->format(config('projecttrack.date_format', 'd M Y')) ?? 'Not set' }} · Current approved deadline: {{ $milestone->current_approved_deadline?->format(config('projecttrack.date_format', 'd M Y')) }}</div></div>
        <form method="POST" action="{{ route('projects.milestones.deadline-extension.store', [$milestone->project, $milestone]) }}">@csrf
            <div class="mb-3"><label class="form-label fw-semibold">Proposed new deadline</label><input type="date" name="proposed_deadline" min="{{ $milestone->current_approved_deadline?->addDay()->toDateString() }}" value="{{ old('proposed_deadline') }}" class="form-control @error('proposed_deadline') is-invalid @enderror" required>@error('proposed_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label fw-semibold">Reason for extension</label><textarea name="reason" rows="6" minlength="20" maxlength="5000" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea><div class="form-text">Explain the cause of delay, impact and mitigation plan.</div>@error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="d-flex justify-content-end gap-2"><a href="{{ route('projects.milestones.show', [$milestone->project, $milestone]) }}" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Submit for approval</button></div>
        </form>
    </div></div>
</x-app-layout>
