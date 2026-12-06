@extends('layouts.admin')
@section('title', 'Create project')
@section('page-heading', 'Project Management')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.projects.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to projects</a>
        <h1 class="h4 fw-bold mt-2 mb-1">Create project</h1>
        <p class="text-secondary mb-0">Add a new real estate project and assign its Director contact.</p>
    </div>
    <section class="section-card p-3 p-lg-4">
        <form method="POST" action="{{ route('admin.projects.store')}}">
            @csrf
            
            @include('admin.projects._form')
        </form>
    </section>
@endsection
