@extends('layouts.admin')
@section('title', 'Create project update')
@section('page-heading', 'Project Updates')
@section('content')
    <div class="mb-4"><a href="{{ route('admin.projects.updates.index', $project) }}" class="small text-decoration-none"><i
                class="bi bi-arrow-left me-1"></i>{{ $project->name }} / Project Updates</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Create project update</h1>
        <p class="text-secondary mb-0">Drafts do not change official progress. Progress changes take effect only after
            publication.</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">Please review the highlighted fields and try again.</div>
    @endif
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="{{ route('admin.projects.updates.store', $project) }}" enctype="multipart/form-data">
            @csrf @include('admin.updates._form')<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top"><a
                    href="{{ route('admin.projects.updates.index', $project) }}"
                    class="btn btn-light border">Cancel</a><button class="btn btn-primary"><i
                        class="bi bi-save me-1"></i>Save draft</button></div>
        </form>
    </section>
@endsection
