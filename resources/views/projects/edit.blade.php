<x-app-layout><x-slot name="header">Edit Project</x-slot>
<div class="mb-4"><h1 class="h4 fw-bold mb-1">Edit {{ $project->name }}</h1><p class="text-secondary small mb-0">Update project details, ownership, team and status.</p></div>
<div class="card section-card">@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<form method="POST" action="{{ route('projects.update',$project) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('projects._form')<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('projects.show',$project) }}" class="btn btn-light border">Cancel</a><button class="btn btn-primary">Save changes</button></div></form></div>
</x-app-layout>
