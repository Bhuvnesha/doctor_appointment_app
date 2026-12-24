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
        $rows = Department::orderBy('name')->get();

        return view('admin/departments/index', compact('rows'));
    }

    public function create(): View
    {
        return view('admin/departments/create');
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($this->validated($request));

        return redirect()->route('departments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(Department $department): View
    {
        return view('admin/departments/show', ['row' => $department]);
    }

    public function edit(Department $department): View
    {
        return view('admin/departments/edit', ['row' => $department]);
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validated($request, $department));

        return redirect()->route('departments.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Record deleted successfully.');
    }

    /**
     * The slug must be unique (ignoring the department being updated) and
     * URL-safe: lowercase letters, numbers and single hyphens.
     *
     * @return array{name: string, slug: string, description: string|null}
     */
    private function validated(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('departments', 'slug')->ignore($department?->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and hyphens.',
        ]);
    }
}
