@extends('layouts.admin')
@section('title', 'Users & Roles')
@section('page-heading', 'Users & Roles')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><h1 class="h4 fw-bold mb-1">Users & Roles</h1><p class="text-secondary mb-0">Manage administrator access to BNI ProjectTrack.</p></div><a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Add user</a></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<form method="GET" class="mb-3"><div class="input-group"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name or email"><button class="btn btn-outline-secondary">Search</button></div></form>
<div class="section-card table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-3">User</th><th>Role</th><th>Status</th><th class="text-end pe-3">Action</th></tr></thead><tbody>@forelse($users as $account)<tr><td class="ps-3"><div class="fw-semibold">{{ $account->name }}</div><div class="small text-secondary">{{ $account->email }}</div></td><td>{{ $account->getRoleNames()->implode(', ') ?: 'No role' }}</td><td><span class="badge text-bg-{{ $account->is_active ? 'success' : 'secondary' }}">{{ $account->is_active ? 'Active' : 'Inactive' }}</span></td><td class="text-end pe-3"><a href="{{ route('admin.users.edit', $account) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">No user accounts found.</td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $users->links() }}</div>
@endsection
