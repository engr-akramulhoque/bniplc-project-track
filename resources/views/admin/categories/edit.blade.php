@extends('layouts.admin')
@section('title', 'Edit Progress Category')
@section('page-heading', 'Edit Progress Category')
@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.projects.categories.index', $project) }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to categories</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Edit category</h1>
        <p class="text-secondary mb-0">{{ $project->name }}</p>
    </div>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="{{ route('admin.projects.categories.update', [$project, $category->id]) }}">
            @csrf @method('PUT')
            @include('admin.categories._form')
        </form>
    </section>
@endsection
