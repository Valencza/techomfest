<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\Organization;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\OrganizationMember;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $organizationId = $membership->organization_id;

        $organization = Organization::findOrFail($organizationId);

        $totalOrganizations = 1;

        $totalDepartments = Department::where(
            'organization_id',
            $organizationId
        )->count();

        $totalMembers = OrganizationMember::where(
            'organization_id',
            $organizationId
        )->count();

        $activeMembers = OrganizationMember::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'active')
            ->count();

        $recentMembers = OrganizationMember::with([
            'user',
            'department'
        ])
            ->where('organization_id', $organizationId)
            ->latest('joined_at')
            ->take(5)
            ->get();

        $departments = Department::where(
            'organization_id',
            $organizationId
        )
            ->withCount('members')
            ->latest()
            ->take(5)
            ->get();

        return view(
            'wellbeing.organization-admin.dashboard',
            compact(
                'organization',
                'totalOrganizations',
                'totalDepartments',
                'totalMembers',
                'activeMembers',
                'recentMembers',
                'departments'
            )
        );
    }
}
