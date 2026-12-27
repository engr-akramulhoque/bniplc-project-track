<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with(['department', 'roles'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim($request->string('q')->toString());

                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('employee_id', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when(
                $request->filled('department'),
                fn($query) => $query->where('department_id', $request->integer('department'))
            )
            ->when(
                $request->filled('role'),
                fn($query) => $query->whereHas(
                    'roles',
                    fn($roles) => $roles->where('name', $request->string('role')->toString())
                )
            )
            ->when($request->input('status') === 'active', fn($query) => $query->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'roles' => Role::where('guard_name', 'web')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $this->validateUser($request);

        if ($request->user()->can('users.assign_roles')) {
            $this->assertRoleAssignment(
                $request->user(),
                $validated['role'] ?? 'employee'
            );
        }

        if ($request->user()->can('permissions.assign_direct')) {
            $this->assertDirectPermissions(
                $request->user(),
                $validated['direct_permissions'] ?? []
            );
        }

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'employee_id' => $validated['employee_id'] ?? null,
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'] ?? null,
                'designation' => $validated['designation'] ?? null,
                'department_id' => $validated['department_id'] ?? null,
                'is_active' => true,
                'password' => Hash::make(str()->random(48)),
            ]);

            $user->syncRoles([
                auth()->user()->can('users.assign_roles')
                    ? ($validated['role'] ?? 'employee')
                    : 'employee'
            ]);

            if (auth()->user()->can('permissions.assign_direct')) {
                $user->syncPermissions($validated['direct_permissions'] ?? []);
            }

            return $user;
        });

        app(AuditLogger::class)->record(
            'permission_changed',
            $user,
            [],
            [
                'roles' => $user->getRoleNames()->values()->all(),
                'direct_permissions' => $user->getDirectPermissions()->pluck('name')->values()->all(),
            ],
            'Initial role and direct permission assignments recorded.'
        );

        $user->sendEmailVerificationNotification();

        $status = Password::sendResetLink(['email' => $user->email]);

        $message = __($status) === $status
            ? 'Employee account created. Configure mail delivery to send the password setup link.'
            : 'Employee account created. ' . __($status);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('status', $message);
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load(['department', 'roles', 'permissions']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        abort_if(
            $user->hasAnyRole(['super-admin', 'system-admin'])
                && !auth()->user()->hasRole('super-admin'),
            403,
            'Only a Super Administrator can edit protected administrator accounts.'
        );

        return view(
            'admin.users.edit',
            ['user' => $user->load(['department', 'roles', 'permissions'])] + $this->formData()
        );
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        abort_if(
            $user->hasAnyRole(['super-admin', 'system-admin'])
                && !$request->user()->hasRole('super-admin'),
            403,
            'Only a Super Administrator can edit protected administrator accounts.'
        );

        $validated = $this->validateUser($request, $user);

        if (
            $request->user()->can('users.assign_roles')
            && ($validated['role'] ?? null) !== $user->roles()->value('name')
        ) {
            $this->assertRoleAssignment(
                $request->user(),
                $validated['role'] ?? 'employee'
            );
        }

        if ($request->user()->can('permissions.assign_direct') && !$request->user()->hasRole('super-admin')) {
            $available = $request->user()->getAllPermissions()->pluck('name')->all();
            $requested = $validated['direct_permissions'] ?? [];

            abort_if(
                array_diff($requested, $available),
                403,
                'You cannot grant direct permissions that are not assigned to your own account.'
            );

            $preserved = $user->getDirectPermissions()
                ->pluck('name')
                ->diff($available)
                ->all();

            $validated['direct_permissions'] = array_values(
                array_unique(array_merge($requested, $preserved))
            );
        } elseif ($request->user()->can('permissions.assign_direct')) {
            $this->assertDirectPermissions(
                $request->user(),
                $validated['direct_permissions'] ?? []
            );
        }

        abort_if(
            $user->hasRole('super-admin')
                && ($validated['role'] ?? 'super-admin') !== 'super-admin'
                && User::role('super-admin')->where('is_active', true)->count() <= 1,
            422,
            'The last active Super Administrator cannot be demoted.'
        );

        $oldAccess = [
            'roles' => $user->getRoleNames()->values()->all(),
            'direct_permissions' => $user->getDirectPermissions()->pluck('name')->values()->all(),
        ];

        DB::transaction(function () use ($validated, $user) {
            $user->update([
                'employee_id' => $validated['employee_id'] ?? null,
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'] ?? null,
                'designation' => $validated['designation'] ?? null,
                'department_id' => $validated['department_id'] ?? null,
            ]);

            if (auth()->user()->can('users.assign_roles')) {
                $user->syncRoles([$validated['role']]);
            }

            if (auth()->user()->can('permissions.assign_direct')) {
                $user->syncPermissions($validated['direct_permissions'] ?? []);
            }
        });

        $newAccess = [
            'roles' => $user->fresh()->getRoleNames()->values()->all(),
            'direct_permissions' => $user->fresh()->getDirectPermissions()->pluck('name')->values()->all(),
        ];

        if ($oldAccess !== $newAccess) {
            app(AuditLogger::class)->record(
                'permission_changed',
                $user,
                $oldAccess,
                $newAccess,
                'User role or direct permissions changed.'
            );
        }

        return redirect()
            ->route('admin.users.show', $user)
            ->with('status', 'Employee information updated successfully.');
    }

    /**
     * Delete a user account.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        // Require delete permission or general user management permission.
        abort_unless(
            $actor->can('users.delete') || $actor->can('users.manage'),
            403,
            'You are not authorized to delete employee accounts.'
        );

        // Prevent deleting your own account.
        abort_if(
            $actor->is($user),
            422,
            'You cannot delete your own account.'
        );

        // Protected administrator accounts can only be deleted by a Super Administrator.
        abort_if(
            $user->hasAnyRole(['super-admin', 'system-admin'])
                && !$actor->hasRole('super-admin'),
            403,
            'Only a Super Administrator can delete protected administrator accounts.'
        );

        // Never allow deletion of the last active Super Administrator.
        abort_if(
            $user->hasRole('super-admin')
                && $user->is_active
                && User::role('super-admin')->where('is_active', true)->count() <= 1,
            422,
            'The last active Super Administrator cannot be deleted.'
        );

        $before = [
            'id' => $user->id,
            'employee_id' => $user->employee_id,
            'name' => $user->name,
            'email' => $user->email,
            'department' => $user->department?->name,
            'roles' => $user->getRoleNames()->values()->all(),
            'direct_permissions' => $user->getDirectPermissions()->pluck('name')->values()->all(),
            'is_active' => $user->is_active,
        ];

        DB::transaction(function () use ($user, $before) {
            // Remove active database sessions.
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();

            // Record deletion before removing the user.
            app(AuditLogger::class)->record(
                'user_deleted',
                $user,
                $before,
                [],
                'Employee account deleted.'
            );

            // Delete the account.
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Employee account deleted successfully.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        abort_if($request->user()->is($user), 422, 'You cannot deactivate your own account.');

        abort_if(
            $user->hasRole('super-admin') && !$request->user()->hasRole('super-admin'),
            403
        );

        abort_if(
            $user->hasRole('super-admin')
                && $user->is_active
                && User::role('super-admin')->where('is_active', true)->count() <= 1,
            422,
            'The last active Super Administrator cannot be deactivated.'
        );

        $active = !$user->is_active;

        abort_unless(
            $request->user()->can($active ? 'users.activate' : 'users.deactivate')
                || $request->user()->can('users.manage'),
            403
        );

        $user->forceFill(['is_active' => $active])->save();

        return back()->with(
            'status',
            $active ? 'Employee account activated.' : 'Employee account deactivated.'
        );
    }

    public function sendPasswordReset(User $user): RedirectResponse
    {
        $this->authorize('resetPassword', User::class);

        abort_if(!$user->is_active, 422, 'Activate this account before sending a password reset link.');

        $status = Password::sendResetLink(['email' => $user->email]);

        return back()->with('status', __($status));
    }

    public function revokeSessions(User $user): RedirectResponse
    {
        $this->authorize('resetPassword', User::class);

        abort_if(
            auth()->user()->is($user),
            422,
            'Use your own profile security settings to manage your current sessions.'
        );

        DB::table('sessions')->where('user_id', $user->id)->delete();

        $user->forceFill(['remember_token' => str()->random(60)])->save();

        return back()->with('status', 'The employee has been signed out of active browser sessions.');
    }

    public function updatePhoto(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $request->validate([
            'photo' => ['required', 'image', 'max:2048'],
        ]);

        $user->updateProfilePhoto($request->file('photo'));

        return back()->with('status', 'Profile photo updated successfully.');
    }

    private function assertRoleAssignment(User $actor, string $roleName): void
    {
        $role = Role::query()
            ->where('guard_name', 'web')
            ->where('name', $roleName)
            ->firstOrFail();

        if (in_array($roleName, ['super-admin', 'system-admin'], true)) {
            abort_unless(
                $actor->hasRole('super-admin'),
                403,
                'Only a Super Administrator can assign protected administrator roles.'
            );

            return;
        }

        if ($actor->hasRole('super-admin')) {
            return;
        }

        $available = $actor->getAllPermissions()->pluck('name')->all();

        abort_if(
            $role->permissions()->whereNotIn('name', $available)->exists(),
            403,
            'You cannot assign a role with permissions beyond your own access.'
        );
    }

    private function assertDirectPermissions(User $actor, array $permissionNames): void
    {
        if ($actor->hasRole('super-admin')) {
            return;
        }

        $available = $actor->getAllPermissions()->pluck('name')->all();

        abort_if(
            array_diff($permissionNames, $available),
            403,
            'You cannot grant direct permissions that are not assigned to your own account.'
        );
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'employee_id' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'employee_id')->ignore($user?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'phone' => ['nullable', 'string', 'max:40'],
            'designation' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')],
            'role' => [
                auth()->user()->can('users.assign_roles') ? 'required' : 'nullable',
                Rule::exists('roles', 'name')->where('guard_name', 'web'),
            ],
            'direct_permissions' => ['sometimes', 'array'],
            'direct_permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')->where('guard_name', 'web'),
            ],
        ]);
    }

    private function formData(): array
    {
        return [
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),

            'roles' => Role::where('guard_name', 'web')
                ->when(
                    !auth()->user()->hasRole('super-admin'),
                    fn($q) => $q->whereNotIn('name', ['super-admin', 'system-admin'])
                )
                ->orderBy('name')
                ->get(),

            'permissions' => Permission::where('guard_name', 'web')
                ->orderBy('name')
                ->get(),
        ];
    }
}
