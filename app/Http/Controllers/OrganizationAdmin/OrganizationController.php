<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');

        $query = Organization::query()->withCount('members');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('slug', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $organizations = $query->orderBy('name')->paginate(10)->withQueryString();

        $totalOrganizations = Organization::count();
        $activeOrganizations = Organization::where('status', 'active')->count();
        $inactiveOrganizations = Organization::where('status', 'inactive')->count();

        return view('wellbeing.organization-admin.organization.index', compact(
            'organizations',
            'search',
            'status',
            'totalOrganizations',
            'activeOrganizations',
            'inactiveOrganizations'
        ));
    }

    public function create()
    {
        return view('wellbeing.organization-admin.organization.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:organizations,slug'],
            'email' => ['required', 'email', 'max:255', 'unique:organizations,email'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        // Check again after auto-generating slug.
        $request->validate([
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash'],
        ]);
        validator(['slug' => $validated['slug']], [
            'slug' => ['required', 'unique:organizations,slug'],
        ])->validate();

        Organization::create($validated);

        return redirect()->route('wellbeing.admin.organizations.index')
            ->with('success', 'Organization successfully created.');
    }

    public function edit(Organization $organization)
    {
        return view('wellbeing.organization-admin.organization.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('organizations', 'slug')->ignore($organization->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('organizations', 'email')->ignore($organization->id)],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $organization->update($validated);

        return redirect()->route('wellbeing.admin.organizations.index')
            ->with('success', 'Organization successfully updated.');
    }

    public function destroy(Organization $organization)
    {
        if ($organization->members()->exists()) {
            return redirect()->route('wellbeing.admin.organizations.index')
                ->with('error', 'Organization cannot be deleted while it still has members.');
        }

        $organization->delete();

        return redirect()->route('wellbeing.admin.organizations.index')
            ->with('success', 'Organization successfully deleted.');
    }
}
