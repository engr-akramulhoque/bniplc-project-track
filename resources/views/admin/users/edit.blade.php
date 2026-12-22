<x-app-layout>
    <x-slot name="header">Edit employee</x-slot>
    <div class="mb-3"><a href="{{ route('admin.users.show', $user) }}" class="small-link"><i class="bi bi-arrow-left me-1"></i>Back to employee</a></div>
    <div class="card section-card"><h1 class="h5 fw-bold mb-1">Update employee information</h1><p class="text-secondary small mb-4">Edit identity, contact, department and access information.</p>
        @if($errors->any())<div class="alert alert-danger">Please review the highlighted fields.<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT') @include('admin.users._form')<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.users.show', $user) }}" class="btn btn-light border btn-sm px-3">Cancel</a><button class="btn btn-primary btn-sm px-4">Save changes</button></div></form>
    </div>
</x-app-layout>
