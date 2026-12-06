@extends('layouts.admin')
@section('title', 'Add Activity')
@section('page-heading', 'Create Activity')
@section('content')
<div class="mb-4"><a href="{{ route('admin.projects.categories.activities.index', [$project, $category->id]) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>{{ $category->name }}</a><h1 class="h4 fw-bold mt-2 mb-1">Add activity</h1><p class="text-secondary mb-0">{{ $project->name }}</p></div>
<section class="section-card p-3 p-lg-4"><form method="POST" action="{{ route('admin.projects.categories.activities.store', [$project, $category->id]) }}">@csrf @include('admin.activities._form')</form></section>
@endsection
