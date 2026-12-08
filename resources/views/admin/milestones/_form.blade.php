<div class="section-card p-3 p-lg-4">
    <div class="mb-3"><label class="form-label">Milestone title *</label><input name="title" class="form-control" maxlength="180" required value="{{ old('title', $milestone->title) }}">@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $milestone->description) }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
    <div class="row g-3 mb-3">
        <div class="col-md-4"><label class="form-label">Milestone type *</label><select name="milestone_type" id="milestone_type" class="form-select" required>@foreach($types as $value=>$label)<option value="{{ $value }}" @selected(old('milestone_type', $milestone->milestone_type) === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-8" id="activity-field"><label class="form-label">Linked activity *</label><select name="project_activity_id" class="form-select"><option value="">Select activity</option>@foreach($activities as $activity)<option value="{{ $activity->id }}" @selected(old('project_activity_id', $milestone->project_activity_id) == $activity->id)>{{ $activity->category?->name ? $activity->category->name.' — ' : '' }}{{ $activity->name }}</option>@endforeach</select>@error('project_activity_id')<div class="text-danger small">{{ $message }}</div>@enderror</div>
    </div>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Target date *</label><input type="date" name="target_date" class="form-control" required value="{{ old('target_date', $milestone->target_date?->format('Y-m-d')) }}">@error('target_date')<div class="text-danger small">{{ $message }}</div>@enderror</div>
        <div class="col-md-4"><label class="form-label">Weight (%)</label><input type="number" step="0.01" min="0" max="100" name="weight" class="form-control" value="{{ old('weight', $milestone->weight ?? 0) }}"></div>
        <div class="col-md-4" id="status-field"><label class="form-label">Status override</label><select name="status" class="form-select"><option value="planned" @selected(old('status', (($milestone->getAttributes()['status'] ?? 'planned') === 'on_hold' ? 'on_hold' : 'planned')) === 'planned')>Planned</option><option value="on_hold" @selected(old('status', (($milestone->getAttributes()['status'] ?? 'planned') === 'on_hold' ? 'on_hold' : 'planned')) === 'on_hold')>On Hold</option></select><small class="text-secondary">Completion and normal status are calculated from approved progress and target date.</small></div>
    </div>
    <div class="mt-3 mb-3"><label class="form-label">Display order</label><input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $milestone->sort_order ?? 0) }}"></div>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $milestone->is_active ?? true))><label class="form-check-label" for="is_active">Active milestone</label></div>
    <div class="d-flex gap-2"><button class="btn btn-primary">Save milestone</button><a href="{{ route('admin.projects.milestones.index',$project) }}" class="btn btn-light">Cancel</a></div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('milestone_type');
    const field = document.getElementById('activity-field');
    const statusField = document.getElementById('status-field');
    const select = field.querySelector('select');
    function toggleActivity() { const linked = type.value === 'activity'; field.classList.toggle('d-none', !linked); statusField.classList.toggle('d-none', linked); select.required = linked; }
    type.addEventListener('change', toggleActivity); toggleActivity();
});
</script>
@endpush
