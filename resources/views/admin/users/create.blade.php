<x-app-layout>
    <x-slot name="header">Create employee account</x-slot>
    <div class="mb-3"><a href="{{ route('admin.users.index') }}" class="small-link"><i class="bi bi-arrow-left me-1"></i>Back to employees</a></div>
    <div class="card section-card"><h1 class="h5 fw-bold mb-1">New employee</h1><p class="text-secondary small mb-4">Create an internal account. A password setup/reset link will be sent to the employee's email address.</p>
        @if($errors->any())<div class="alert alert-danger">Please review the highlighted fields.<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('admin.users.store') }}">@csrf @include('admin.users._form')<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.users.index') }}" class="btn btn-light border btn-sm px-3">Cancel</a><button class="btn btn-primary btn-sm px-4">Create employee</button></div></form>
    </div>
</x-app-layout>
