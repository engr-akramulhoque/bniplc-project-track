@extends('layouts.admin')
@section('title', 'Add Progress Category')
@section('page-heading', 'Add Progress Category')
@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.projects.categories.index', $project) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to categories</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Add category</h1>
        <p class="text-secondary mb-0">{{ $project->name }}</p>
    </div>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="{{ route('admin.projects.categories.store', $project) }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </section>
@endsection
