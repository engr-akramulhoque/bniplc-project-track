<div class="row g-3">
    <div class="col-12">
        <label for="name" class="form-label fw-semibold">Category name <span class="text-danger">*</span></label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="150"
               class="form-control @error('name') is-invalid @enderror" required placeholder="e.g. Structural Work">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="3000"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Briefly describe the work included in this category">{{ old('description', $category->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="sort_order" class="form-label fw-semibold">Display order <span class="text-danger">*</span></label>
        <input id="sort_order" type="number" name="sort_order" min="0" max="65535"
               value="{{ old('sort_order', $category->sort_order) }}"
               class="form-control @error('sort_order') is-invalid @enderror" required>
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="alert alert-info small mt-3 mb-0">
    New categories are saved as inactive with a 0.00% weight. Use Weight allocation to assign weights and activate categories while keeping the active total at exactly 100%.
</div>
<div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.projects.categories.index', $project) }}" class="btn btn-light border">Cancel</a>
    <button class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>{{ $category->exists ? 'Save changes' : 'Create category' }}</button>
</div>
