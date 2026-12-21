@php
    $selectedProject = old('project_id', $report->project_id ?? request('project_id'));
    $selectedMilestone = old('milestone_id', $report->milestone_id ?? '');
    $selectedUpdate = old('update_id', $report->update_id ?? '');
    $allMilestones = $projects->flatMap(fn ($project) => $project->milestones)->values();
    $allUpdates = \App\Models\Update::whereIn('project_id', $projects->pluck('id'))->active()->orderBy('reference_number')->get(['id','project_id','milestone_id','reference_number','title']);
@endphp
<div class="card section-card">
    <div class="row g-3 mb-3">
        <div class="col-md-4"><label class="form-label fw-semibold">Project <span class="text-danger">*</span></label><select name="project_id" id="dailyProject" class="form-select" required><option value="">Select project</option>@foreach($projects as $project)<option value="{{ $project->id }}" @selected($selectedProject==$project->id)>{{ $project->code }} · {{ $project->name }}</option>@endforeach</select>@error('project_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label fw-semibold">Milestone</label><select name="milestone_id" id="dailyMilestone" class="form-select"><option value="">Project-level report (no milestone)</option>@foreach($allMilestones as $milestone)<option value="{{ $milestone->id }}" data-project="{{ $milestone->project_id }}" @selected($selectedMilestone==$milestone->id)>{{ $milestone->code }} · {{ $milestone->name }}</option>@endforeach</select>@error('milestone_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label fw-semibold">Related update</label><select name="update_id" id="dailyUpdate" class="form-select"><option value="">No specific update</option>@foreach($allUpdates as $update)<option value="{{ $update->id }}" data-project="{{ $update->project_id }}" data-milestone="{{ $update->milestone_id }}" @selected($selectedUpdate==$update->id)>{{ $update->reference_number }} · {{ $update->title }}</option>@endforeach</select>@error('update_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
    </div>
    <div class="row g-3 mb-3"><div class="col-md-4"><label class="form-label fw-semibold">Report date <span class="text-danger">*</span></label><input type="date" name="report_date" class="form-control" max="{{ today()->format('Y-m-d') }}" value="{{ old('report_date',isset($report)?$report->report_date->format('Y-m-d'):today()->format('Y-m-d')) }}" required>@error('report_date')<div class="text-danger small">{{ $message }}</div>@enderror</div></div>
    <div class="mb-3"><label class="form-label fw-semibold">Progress description <span class="text-danger">*</span></label><textarea name="description" rows="7" class="form-control" maxlength="30000" required placeholder="Describe today's activities, achievements, blockers and next steps...">{{ old('description',$report->description ?? '') }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
    <div class="row g-3"><div class="col-md-6"><label class="form-label fw-semibold">Photograph</label><input type="file" name="photograph" class="form-control" accept="image/jpeg,image/png,image/webp"> <div class="form-text">JPG, PNG or WebP; maximum 5 MB.</div>@error('photograph')<div class="text-danger small">{{ $message }}</div>@enderror @if(isset($report)&&$report->photograph_path)<div class="mt-2"><a href="{{ route('daily-reports.photograph',$report) }}" target="_blank">View current photograph</a></div>@endif</div><div class="col-12">@can('projects.manage')<label class="form-check border rounded p-3"><input class="form-check-input" type="checkbox" name="is_public" value="1" @checked(old('is_public',$report->is_public ?? false))><span class="form-check-label fw-semibold">Publish this photograph on the public project website</span><div class="form-text">Only the photograph is public; the report description and documents remain internal.</div></label>@else<small class="text-muted">Photographs are private unless a Project Administrator explicitly publishes them.</small>@endcan</div>
    <div class="col-md-6"><label class="form-label fw-semibold">Supporting documents</label><input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.jpg,.jpeg,.png"><div class="form-text">Up to 5 files, maximum 10 MB each.</div>@error('documents')<div class="text-danger small">{{ $message }}</div>@enderror @error('documents.*')<div class="text-danger small">{{ $message }}</div>@enderror</div></div>
    @if(isset($report)&&$report->documents->isNotEmpty())<div class="mt-3"><div class="fw-semibold small mb-2">Existing supporting documents</div>@foreach($report->documents as $document)<div class="d-flex justify-content-between align-items-center border rounded p-2 mb-1"><a href="{{ route('daily-reports.documents.download',[$report,$document]) }}">{{ $document->original_name }}</a>@can('update',$report)<form method="POST" action="{{ route('daily-reports.documents.destroy',[$report,$document]) }}" onsubmit="return confirm('Remove this document?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>@endcan</div>@endforeach</div>@endif
    <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ isset($report)?route('daily-reports.show',$report):route('daily-reports.index') }}" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Save daily report</button></div>
</div>
<script>
(() => {
    const project = document.getElementById('dailyProject'), milestone = document.getElementById('dailyMilestone'), update = document.getElementById('dailyUpdate');
    const filter = () => {
        [...milestone.options].forEach(o => { if (o.value) o.hidden = o.dataset.project !== project.value; });
        if (milestone.selectedOptions[0]?.hidden) milestone.value = '';
        [...update.options].forEach(o => { if (o.value) o.hidden = o.dataset.project !== project.value || (milestone.value && o.dataset.milestone !== milestone.value); });
        if (update.selectedOptions[0]?.hidden) update.value = '';
    };
    project.addEventListener('change', filter); milestone.addEventListener('change', filter); filter();
})();
</script>
