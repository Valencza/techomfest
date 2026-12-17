<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\OrganizationMember;
use App\Models\Wellbeing\OrganizationInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    private function membership()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership && $membership->role === 'admin', 403);
        return $membership;
    }

    public function index(Request $request)
    {
        $membership = $this->membership();
        $organizationId = $membership->organization_id;

        $query = OrganizationMember::with(['user', 'department'])
            ->where('organization_id', $organizationId);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }
        if ($request->filled('department_id')) $query->where('department_id', $request->department_id);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('role')) $query->where('role', $request->role);

        $members = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $invitations = OrganizationInvitation::where('organization_id', $organizationId)->orderByDesc('created_at')->limit(50)->get();
        $departments = Department::where('organization_id', $organizationId)->orderBy('name')->get();
        $totalMembers = OrganizationMember::where('organization_id', $organizationId)->count();
        $activeMembers = OrganizationMember::where('organization_id', $organizationId)->where('status', 'active')->count();
        $pendingMembers = OrganizationMember::where('organization_id', $organizationId)->where('status', 'pending')->count();
        $assignedDepartments = OrganizationMember::where('organization_id', $organizationId)->whereNotNull('department_id')->distinct('department_id')->count('department_id');

        return view('wellbeing.organization-admin.member.index', compact('members', 'departments', 'invitations', 'totalMembers', 'activeMembers', 'pendingMembers', 'assignedDepartments'));
    }

    /** Add an existing user account to the current organization. */
    public function store(Request $request)
    {
        $membership = $this->membership();
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', Rule::in(['employee', 'hr', 'admin'])],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('organization_id', $membership->organization_id)],
        ]);
        $user = User::where('email', $data['email'])->firstOrFail();
        if (OrganizationMember::where('organization_id', $membership->organization_id)->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'User sudah menjadi anggota organisasi ini.'])->withInput();
        }
        OrganizationMember::create([
            'organization_id' => $membership->organization_id,
            'user_id' => $user->id,
            'department_id' => $data['department_id'] ?? null,
            'role' => $data['role'],
            'status' => 'active',
            'joined_at' => now(),
        ]);
        return redirect()->route('wellbeing.admin.members.index')->with('success', 'Member berhasil ditambahkan.');
    }

    public function update(Request $request, OrganizationMember $member)
    {
        $membership = $this->membership();
        abort_unless((int) $member->organization_id === (int) $membership->organization_id, 404);
        abort_if((int) $member->user_id === (int) Auth::id() && $request->input('status') === 'inactive', 422, 'Anda tidak dapat menonaktifkan keanggotaan sendiri.');
        $data = $request->validate([
            'role' => ['required', Rule::in(['employee', 'hr', 'admin'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'pending'])],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('organization_id', $membership->organization_id)],
        ]);
        $member->update($data);
        return redirect()->route('wellbeing.admin.members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(OrganizationMember $member)
    {
        $membership = $this->membership();
        abort_unless((int) $member->organization_id === (int) $membership->organization_id, 404);
        abort_if((int) $member->user_id === (int) Auth::id(), 422, 'Anda tidak dapat menghapus keanggotaan sendiri.');
        $member->delete();
        return redirect()->route('wellbeing.admin.members.index')->with('success', 'Member berhasil dikeluarkan dari organisasi.');
    }
}
