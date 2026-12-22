<x-app-layout>
    <x-slot name="header">Roles & Permissions</x-slot>
    <div class="mb-3"><h1 class="h4 mb-1">Role permission matrix</h1><p class="text-muted mb-0">Assign granular permissions to operational roles. Super Administrator and System Administrator roles are protected from modification here.</p></div>
    @foreach($roles as $role)
        <form method="POST" action="{{ route('admin.settings.roles.update',$role) }}" class="card border-0 shadow-sm mb-3">
            @csrf @method('PUT')
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center"><strong>{{ str($role->name)->replace('-',' ')->title() }}</strong>@can('roles.update')<button class="btn btn-sm btn-primary">Save permissions</button>@endcan</div>
            <div class="card-body"><div class="row g-2">@foreach($permissions as $permission)<div class="col-12 col-md-6 col-xl-4"><label class="form-check border rounded p-2 ps-5 h-100"><input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" @checked($role->permissions->contains('name',$permission->name)) @cannot('roles.update') disabled @endcannot><span class="form-check-label"><strong class="d-block small">{{ $permission->name }}</strong><small class="text-muted">{{ $permission->description ?? '' }}</small></span></label></div>@endforeach</div></div>
        </form>
    @endforeach
</x-app-layout>
