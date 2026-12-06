@extends('layouts.admin')
@section('title', 'Progress Categories')
@section('page-heading', 'Progress Category Management')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <a href="{{ route('admin.projects.show', $project) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>{{ $project->name }}</a>
            <h1 class="h4 fw-bold mt-2 mb-1">Progress categories</h1>
            <p class="text-secondary mb-0">Define the weighted progress structure for this project.</p>
        </div>
        <a href="{{ route('admin.projects.categories.create', $project) }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add category</a>
    </div>

    @if (session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if (session('error'))<div class="alert alert-warning alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Total categories</div>
                <div class="fs-3 fw-bold">{{ $categories->count() }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Active categories</div>
                <div class="fs-3 fw-bold">{{ $activeCount }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Active weight allocation</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="fs-3 fw-bold">{{ number_format($activeWeight, 2) }}%</div>
                    <span class="badge text-bg-{{ abs($activeWeight - 100) < 0.001 ? 'success' : 'warning' }}">{{ abs($activeWeight - 100) < 0.001 ? 'Valid' : 'Needs allocation' }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="metric-card p-3">
                <div class="text-secondary small">Overall project progress</div>
                <div class="fs-3 fw-bold">{{ number_format($project->progress, 2) }}%</div>
            </div>
        </div>
    </div>

    <section class="section-card overflow-hidden mb-3">
        <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-sm-row justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-bold mb-1">Category directory</h2>
                <p class="small text-secondary mb-0">Categories are unique to this project. New categories are created inactive.</p>
            </div>
            <span class="small text-secondary align-self-sm-center">{{ $categories->count() }} record(s)</span>
        </div>
        @if ($categories->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="metric-icon mx-auto mb-3"><i class="bi bi-diagram-3"></i></div>
                <h3 class="h6 fw-bold">No progress categories yet</h3>
                <p class="small text-secondary">Add categories such as Structural Work, Architectural Work or Electrical Work.</p>
                <a href="{{ route('admin.projects.categories.create', $project) }}" class="btn btn-primary btn-sm">Create first category</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-3">Order</th><th>Category</th><th>Weight</th><th>Progress</th><th>Status</th><th class="text-end pe-3">Actions</th></tr></thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="ps-3 text-secondary">{{ $category->sort_order }}</td>
                            <td>
                                <div class="fw-semibold">{{ $category->name }}</div>
                                @if ($category->description)<div class="small text-secondary">{{ Str::limit($category->description, 100) }}</div>@endif
                            </td>
                            <td class="fw-semibold">{{ number_format((float) $category->weight, 2) }}%</td>
                            <td>{{ number_format($category->progress, 2) }}%</td>
                            <td><span class="badge text-bg-{{ $category->is_active ? 'success' : 'secondary' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.projects.categories.activities.index', [$project, $category->id]) }}" class="btn btn-sm btn-outline-primary" title="Manage activities"><i class="bi bi-list-task me-1"></i>Activities</a>
                                <a href="{{ route('admin.projects.categories.edit', [$project, $category->id]) }}" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if (!$category->is_active)
                                    <form method="POST" action="{{ route('admin.projects.categories.destroy', [$project, $category->id]) }}" class="d-inline" onsubmit="return confirm('Delete this inactive category?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-light border" disabled title="Active categories cannot be deleted"><i class="bi bi-lock"></i></button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="section-card p-3 p-lg-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1">Weight allocation</h2>
                <p class="small text-secondary mb-0">Set all weights and activation states together. Only active categories count toward 100%.</p>
            </div>
            <span class="badge text-bg-light border align-self-start">No auto redistribution</span>
        </div>

        @if ($categories->isEmpty())
            <div class="alert alert-info mb-0">Create at least one category before configuring allocation.</div>
        @else
            <form method="POST" action="{{ route('admin.projects.categories.allocation', $project) }}">
                @csrf @method('PUT')
                @error('categories')<div class="alert alert-danger">{{ $message }}</div>@enderror
                @foreach ($categories as $category)
                    <div class="row g-2 align-items-center py-3 border-bottom">
                        <div class="col-12 col-md-5">
                            <div class="fw-semibold">{{ $category->name }}</div>
                            <div class="small text-secondary">Display order: {{ $category->sort_order }}</div>
                        </div>
                        <div class="col-7 col-md-3">
                            <label class="form-label small mb-1" for="weight-{{ $category->id }}">Weight (%)</label>
                            <input id="weight-{{ $category->id }}" type="number" name="categories[{{ $category->id }}][weight]"
                                   value="{{ old("categories.{$category->id}.weight", number_format((float) $category->weight, 2, '.', '')) }}"
                                   min="0" max="100" step="0.01" class="form-control @error("categories.{$category->id}.weight") is-invalid @enderror" required>
                            @error("categories.{$category->id}.weight")<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-5 col-md-4">
                            <input type="hidden" name="categories[{{ $category->id }}][is_active]" value="0">
                            <div class="form-check mt-3 mt-md-4">
                                <input class="form-check-input" type="checkbox" id="active-{{ $category->id }}"
                                       name="categories[{{ $category->id }}][is_active]" value="1"
                                       @checked(old("categories.{$category->id}.is_active", $category->is_active ? '1' : '0') == '1')>
                                <label class="form-check-label fw-semibold" for="active-{{ $category->id }}">Active</label>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-3">
                    <p class="small text-secondary mb-0">The save will be rejected unless active category weights total exactly 100.00%.</p>
                    <button class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Save allocation</button>
                </div>
            </form>
        @endif
    </section>
@endsection
