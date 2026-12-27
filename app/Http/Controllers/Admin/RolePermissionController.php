<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    private const PROTECTED = ['super-admin', 'system-admin'];

    public function index(Request $request): View
    {
        abort_unless($request->user()->can('roles.view') || $request->user()->can('roles.create') || $request->user()->can('roles.update') || $request->user()->can('roles.delete'), 403);
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->with('permissions')
            ->orderBy('name')
            ->get();
        $permissions = Permission::query()->where('guard_name', 'web')->orderBy('name')->get()->groupBy(fn($permission) => Str::before($permission->name, '.'));
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('roles.create'), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', 'regex:/^[a-z][a-z0-9-]*$/', Rule::unique('roles', 'name')->where('guard_name', 'web')],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);
        abort_if(in_array($data['name'], self::PROTECTED, true), 422, 'This role name is reserved.');
        $this->assertGrantablePermissions($request, $data['permissions'] ?? []);
        $role = DB::transaction(function () use ($data) {
            $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
            $role->syncPermissions($data['permissions'] ?? []);
            return $role;
        });
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $audit->record('role_created', $role, [], ['name' => $role->name, 'permissions' => $data['permissions'] ?? []], 'A custom role was created.', 'Role & Permissions');
        return back()->with('status', 'Role created successfully.');
    }

    public function update(Request $request, Role $role, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('roles.update'), 403);
        abort_unless($role->guard_name === 'web', 404);
        abort_if(in_array($role->name, self::PROTECTED, true), 403, 'Built-in administrator roles are protected.');
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);
        $before = $role->permissions()->pluck('name')->all();
        $after = array_values(array_unique($data['permissions'] ?? []));
        if (!$request->user()->hasRole('super-admin')) {
            $available = $request->user()->getAllPermissions()->pluck('name')->all();
            abort_if(array_diff($after, $available), 403, 'You cannot grant permissions that are not assigned to your own account.');
            // Preserve existing permissions outside the actor's authority; they are
            // shown disabled in the interface and cannot be removed or granted here.
            $after = array_values(array_unique(array_merge($after, array_diff($before, $available))));
        }
        $role->syncPermissions($after);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $audit->record('role_permissions_changed', $role, ['permissions' => $before], ['permissions' => $after], 'Role permissions were changed.', 'Role & Permissions');
        return back()->with('status', 'Role permissions updated.');
    }

    private function assertGrantablePermissions(Request $request, array $permissionNames): void
    {
        if ($request->user()->hasRole('super-admin')) return;
        $available = $request->user()->getAllPermissions()->pluck('name')->all();
        abort_if(array_diff($permissionNames, $available), 403, 'You cannot grant permissions that are not assigned to your own account.');
    }

    public function destroy(Request $request, Role $role, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()->can('roles.delete'), 403);
        abort_unless($role->guard_name === 'web', 404);
        abort_if(in_array($role->name, self::PROTECTED, true), 403, 'Built-in administrator roles cannot be deleted.');
        abort_if($role->users()->exists(), 422, 'This role is assigned to users. Reassign those users before deleting it.');
        $before = ['name' => $role->name, 'permissions' => $role->permissions()->pluck('name')->all()];
        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $audit->record('role_deleted', null, $before, [], 'A custom role was deleted.', 'Role & Permissions');
        return back()->with('status', 'Role deleted.');
    }
}
