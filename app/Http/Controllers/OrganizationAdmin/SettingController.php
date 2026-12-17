<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    private function organization(): Organization
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership && $membership->role === 'admin', 403);
        return Organization::findOrFail($membership->organization_id);
    }

    public function index()
    {
        $organization = $this->organization();
        return view('wellbeing.organization-admin.setting.index', compact('organization'));
    }

    public function update(Request $request)
    {
        $organization = $this->organization();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('organizations', 'slug')->ignore($organization->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
        $organization->update($data);
        return redirect()->route('wellbeing.admin.settings')->with('success', 'Pengaturan organisasi berhasil disimpan.');
    }
}
