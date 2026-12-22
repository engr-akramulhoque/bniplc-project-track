<x-app-layout>
    <x-slot name="header">Create Project</x-slot>
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Create a project</h1>
        <p class="text-secondary small mb-0">Project code and reference are generated automatically when not supplied.
        </p>
    </div>
    <div class="card section-card">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">@csrf
            @include('projects._form')<div class="d-flex justify-content-end gap-2 mt-4"><a
                    href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a><button
                    class="btn btn-primary">Create project</button></div>
        </form>
    </div>
</x-app-layout>
