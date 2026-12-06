@extends('layouts.admin')
@section('title', 'Edit Milestone')
@section('page-heading', 'Edit Milestone')
@section('content')<div class="mb-3"><a href="{{ route('admin.projects.milestones.index',$project) }}" class="small text-decoration-none">← Back to milestones · {{ $project->name }}</a></div><form method="POST" action="{{ route('admin.projects.milestones.update',[$project,$milestone]) }}">@csrf @method('PUT') @include('admin.milestones._form')</form>@endsection
