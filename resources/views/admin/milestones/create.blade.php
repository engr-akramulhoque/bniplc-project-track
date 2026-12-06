@extends('layouts.admin')
@section('title', 'Add Milestone')
@section('page-heading', 'Add Milestone')
@section('content')<div class="mb-3"><a href="{{ route('admin.projects.milestones.index',$project) }}" class="small text-decoration-none">← Back to milestones · {{ $project->name }}</a></div><form method="POST" action="{{ route('admin.projects.milestones.store',$project) }}">@csrf @include('admin.milestones._form')</form>@endsection
