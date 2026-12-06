@php
    $editing = $project->exists;
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="project_code" class="form-label fw-semibold">Project code <span class="text-danger">*</span></label>
        <input id="project_code" name="project_code" value="{{ old('project_code', $project->project_code) }}"
               class="form-control @error('project_code') is-invalid @enderror" maxlength="40"
               placeholder="e.g. BNI-RES-001" required>
        @error('project_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">A unique internal reference for this project.</div>
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Project name <span class="text-danger">*</span></label>
        <input id="name" name="name" value="{{ old('name', $project->name) }}"
               class="form-control @error('name') is-invalid @enderror" maxlength="255"
               placeholder="e.g. BNI Green Heights" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="location" class="form-label fw-semibold">Project location <span class="text-danger">*</span></label>
        <input id="location" name="location" value="{{ old('location', $project->location) }}"
               class="form-control @error('location') is-invalid @enderror" maxlength="255"
               placeholder="Area, city" required>
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Project status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $project->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Project description</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Briefly describe the project scope and purpose">{{ old('description', $project->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12"><hr class="my-2"><h2 class="h6 fw-bold mb-0">Director information</h2>
        <p class="text-secondary small mb-0">Each project has exactly one Director email recipient.</p>
    </div>
    <div class="col-md-6">
        <label for="director_name" class="form-label fw-semibold">Director name <span class="text-danger">*</span></label>
        <input id="director_name" name="director_name" value="{{ old('director_name', $project->director_name) }}"
               class="form-control @error('director_name') is-invalid @enderror" required>
        @error('director_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="director_email" class="form-label fw-semibold">Director email <span class="text-danger">*</span></label>
        <input id="director_email" type="email" name="director_email"
               value="{{ old('director_email', $project->director_email) }}"
               class="form-control @error('director_email') is-invalid @enderror" required>
        @error('director_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12"><hr class="my-2"><h2 class="h6 fw-bold mb-0">Project timeline</h2></div>
    <div class="col-md-6">
        <label for="start_date" class="form-label fw-semibold">Start date</label>
        <input id="start_date" type="date" name="start_date"
               value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}"
               class="form-control @error('start_date') is-invalid @enderror">
        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="expected_completion_date" class="form-label fw-semibold">Expected completion date</label>
        <input id="expected_completion_date" type="date" name="expected_completion_date"
               value="{{ old('expected_completion_date', optional($project->expected_completion_date)->format('Y-m-d')) }}"
               class="form-control @error('expected_completion_date') is-invalid @enderror">
        @error('expected_completion_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-light border">Cancel</a>
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check2-circle me-1"></i>{{ $editing ? 'Save changes' : 'Create project' }}
    </button>
</div>
