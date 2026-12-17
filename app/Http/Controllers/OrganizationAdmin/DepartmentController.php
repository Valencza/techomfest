<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\Organization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::with('organization')
            ->withCount('members');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'ilike', "%{$search}%");
        }

        $departments = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalDepartments = Department::count();
        $activeDepartments = $totalDepartments;

        $totalMembers = Department::withCount('members')
            ->get()
            ->sum('members_count');

        return view(
            'wellbeing.organization-admin.department.index',
            compact(
                'departments',
                'totalDepartments',
                'activeDepartments',
                'totalMembers'
            )
        );
    }

    public function create()
    {
        $organizations = Organization::orderBy('name')->get();

        return view(
            'wellbeing.organization-admin.department.create',
            compact('organizations')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'exists:organizations,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'name')
                    ->where('organization_id', $request->organization_id),
            ],
        ], [
            'organization_id.required' => 'Organization wajib dipilih.',
            'organization_id.exists' => 'Organization tidak ditemukan.',
            'name.required' => 'Nama department wajib diisi.',
            'name.max' => 'Nama department maksimal 100 karakter.',
            'name.unique' => 'Department tersebut sudah terdaftar di organization ini.',
        ]);

        Department::create($validated);

        return redirect()
            ->route('wellbeing.admin.departments.index')
            ->with('success', 'Department berhasil ditambahkan.');
    }

    public function edit(Department $department)
    {
        $organizations = Organization::orderBy('name')->get();

        return view(
            'wellbeing.organization-admin.department.edit',
            compact('department', 'organizations')
        );
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'exists:organizations,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('departments', 'name')
                    ->where('organization_id', $request->organization_id)
                    ->ignore($department->id),
            ],
        ], [
            'organization_id.required' => 'Organization wajib dipilih.',
            'organization_id.exists' => 'Organization tidak ditemukan.',
            'name.required' => 'Nama department wajib diisi.',
            'name.max' => 'Nama department maksimal 100 karakter.',
            'name.unique' => 'Department tersebut sudah terdaftar di organization ini.',
        ]);

        $department->update($validated);

        return redirect()
            ->route('wellbeing.admin.departments.index')
            ->with('success', 'Department berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        if ($department->members()->exists()) {
            return redirect()
                ->route('wellbeing.admin.departments.index')
                ->with('error', 'Department tidak dapat dihapus karena masih memiliki member.');
        }

        $department->delete();

        return redirect()
            ->route('wellbeing.admin.departments.index')
            ->with('success', 'Department berhasil dihapus.');
    }
}
