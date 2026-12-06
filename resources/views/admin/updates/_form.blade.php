@php($selectedCategory = old('project_progress_id', $update->project_progress_id))
<div class="row g-3">
    <div class="col-12"><label class="form-label fw-semibold" for="title">Update title *</label><input
            class="form-control @error('title') is-invalid @enderror" id="title" name="title" maxlength="180"
            value="{{ old('title', $update->title) }}" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold" for="update_type">Update type *</label><select
            class="form-select" id="update_type" name="update_type" required>
            @foreach (\App\Models\ProjectUpdate::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('update_type', $update->update_type ?: 'progress') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold" for="project_progress_id">Progress
            category</label><select class="form-select" id="project_progress_id" name="project_progress_id">
            <option value="">No category / general announcement</option>
            @foreach ($categories as $item)
                <option value="{{ $item->id }}" @selected((string) $selectedCategory === (string) $item->id)>{{ $item->name }}</option>
            @endforeach
        </select>
        @error('project_progress_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6"><label class="form-label fw-semibold" for="project_activity_id">Related
            activity</label><select class="form-select" id="project_activity_id" name="project_activity_id">
            <option value="">No activity</option>
            @foreach ($categories as $item)
                @foreach ($item->activities as $activity)
                    <option data-category="{{ $item->id }}" value="{{ $activity->id }}"
                        @selected((string) old('project_activity_id', $update->project_activity_id) === (string) $activity->id)>{{ $item->name }} — {{ $activity->name }}</option>
                @endforeach
            @endforeach
        </select>
        @error('project_activity_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6" id="completion-wrap"><label class="form-label fw-semibold" for="proposed_completion">Proposed
            new completion (%)</label><input class="form-control @error('proposed_completion') is-invalid @enderror"
            type="number" min="0" max="100" step="0.01" id="proposed_completion"
            name="proposed_completion" value="{{ old('proposed_completion', $update->proposed_completion) }}">
        @error('proposed_completion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            This absolute percentage is applied only after publication.</div>
    </div>
    <div class="col-12"><label class="form-label fw-semibold" for="body">Update details *</label>
        <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="6"
            required>{{ old('body', $update->body) }}</textarea>
        @error('body')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12"><label class="form-label fw-semibold" for="attachments">Supporting documents /
            photographs</label><input class="form-control @error('attachments.*') is-invalid @enderror" type="file"
            id="attachments" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx">
        <div class="form-text">Maximum 10 files, 10 MB each. PDF, images, Word and Excel files are accepted.</div>
        @error('attachments.*')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
    @if ($update->exists && $update->attachments->isNotEmpty())
        <div class="col-12">
            <div class="fw-semibold small mb-2">Existing attachments</div>
            @foreach ($update->attachments as $file)
                <div class="small"><i class="bi bi-paperclip me-1"></i><a
                        href="{{ route('admin.projects.updates.attachments.download', [$project, $update, $file->id]) }}">{{ $file->original_name }}</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@push('scripts')
    <script>
        (() => {
            const type = document.getElementById('update_type'),
                cat = document.getElementById('project_progress_id'),
                activity = document.getElementById('project_activity_id'),
                wrap = document.getElementById('completion-wrap'),
                completion = document.getElementById('proposed_completion');
            const sync = () => {
                const progress = type.value === 'progress';
                wrap.hidden = !progress;
                completion.required = progress;
                [...activity.options].forEach(o => {
                    if (!o.value) return;
                    o.hidden = !!cat.value && o.dataset.category !== cat.value;
                });
                if (activity.selectedOptions[0]?.hidden) activity.value = '';
            };
            type.addEventListener('change', sync);
            cat.addEventListener('change', sync);
            sync();
        })();
    </script>
@endpush
