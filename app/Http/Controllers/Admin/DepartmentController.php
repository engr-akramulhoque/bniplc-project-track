<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Department::class);
        return view('admin.departments.index', ['departments' => Department::withCount('employees')->orderBy('name')->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Department::class);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
            'code' => ['required', 'string', 'max:30', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        Department::create($data);
        return back()->with('status', 'Department created successfully.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $this->authorize('update', Department::class);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($department->id)],
            'code' => ['required', 'string', 'max:30', Rule::unique('departments')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $department->update($data);
        return back()->with('status', 'Department updated successfully.');
    }
}
