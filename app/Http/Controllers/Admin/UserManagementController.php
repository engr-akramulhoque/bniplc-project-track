<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('roles')->when($request->filled('search'), function ($query) use ($request) {
            $term = $request->string('search')->toString();
            $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
        })->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['account' => new User(['is_active' => true]), 'roles' => Role::where('guard_name', 'web')->orderBy('name')->pluck('name')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(12)],
            'role' => ['required', Rule::exists('roles', 'name')->where('guard_name', 'web')],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $user = User::create([
            'name' => $data['name'], 'email' => mb_strtolower($data['email']),
            'password' => $data['password'], 'email_verified_at' => now(),
            'is_active' => $request->boolean('is_active', true),
        ]);
        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')->with('success', 'User account created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['account' => $user->load('roles'), 'roles' => Role::where('guard_name', 'web')->orderBy('name')->pluck('name')]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', Password::min(12)],
            'role' => ['required', Rule::exists('roles', 'name')->where('guard_name', 'web')],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $active = $request->boolean('is_active');
        if (!$active && (int) $request->user()->id === (int) $user->id) {
            return back()->withErrors(['is_active' => 'You cannot deactivate your own account.'])->withInput();
        }
        if (!$active && $user->hasRole('Admin') && User::where('is_active', true)->whereHas('roles', fn ($q) => $q->where('name', 'Admin'))->count() <= 1) {
            return back()->withErrors(['is_active' => 'The last active administrator cannot be deactivated.'])->withInput();
        }
        if ($user->hasRole('Admin') && $data['role'] !== 'Admin' && User::where('is_active', true)->whereHas('roles', fn ($q) => $q->where('name', 'Admin'))->count() <= 1) {
            return back()->withErrors(['role' => 'The last active administrator cannot be demoted.'])->withInput();
        }
        if ((int) $request->user()->id === (int) $user->id && $data['role'] !== 'Admin') {
            return back()->withErrors(['role' => 'You cannot remove your own administrator role.'])->withInput();
        }

        DB::transaction(function () use ($user, $data, $request, $active): void {
            $payload = ['name' => $data['name'], 'email' => mb_strtolower($data['email']), 'is_active' => $active];
            if (!empty($data['password'])) {
                $payload['password'] = $data['password'];
            }
            $user->update($payload);
            $user->syncRoles([$data['role']]);
        });

        return redirect()->route('admin.users.index')->with('success', 'User account updated.');
    }
}
