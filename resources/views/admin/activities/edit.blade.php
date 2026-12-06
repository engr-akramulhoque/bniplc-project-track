@extends('layouts.admin')
@section('title', 'Edit Activity')
@section('page-heading', 'Edit Activity')
@section('content')
<div class="mb-4"><a href="{{ route('admin.projects.categories.activities.index', [$project, $category->id]) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>{{ $category->name }}</a><h1 class="h4 fw-bold mt-2 mb-1">Edit activity</h1><p class="text-secondary mb-0">{{ $activity->name }} · {{ $project->name }}</p></div>
<section class="section-card p-3 p-lg-4"><form method="POST" action="{{ route('admin.projects.categories.activities.update', [$project, $category->id, $activity->id]) }}">@csrf @method('PUT') @include('admin.activities._form')</form></section>
@endsection
