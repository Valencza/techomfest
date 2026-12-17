<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wellbeing\Department;
use App\Models\Wellbeing\OrganizationInvitation;
use App\Models\Wellbeing\OrganizationMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    private function adminMembership()
    {
        $membership = Auth::user()->activeWellbeingMembership();
        abort_unless($membership && $membership->role === 'admin', 403);
        return $membership;
    }

    public function store(Request $request)
    {
        $membership = $this->adminMembership();
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', Rule::in(['employee', 'hr'])],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('organization_id', $membership->organization_id)],
        ]);
        $user = User::where('email', $data['email'])->first();
        if ($user && OrganizationMember::where('organization_id', $membership->organization_id)->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'Pengguna sudah menjadi anggota organisasi ini.'])->withInput();
        }
        $existing = OrganizationInvitation::where('organization_id', $membership->organization_id)
            ->where('email', $data['email'])->where('status', 'pending')->first();
        if ($existing && $existing->expires_at->isFuture()) {
            return back()->withErrors(['email' => 'Undangan aktif untuk email ini sudah ada.'])->withInput();
        }
        if ($existing) $existing->update(['status' => 'expired']);
        $plainToken = Str::random(64);
        $invitation = OrganizationInvitation::create([
            'organization_id' => $membership->organization_id,
            'email' => $data['email'], 'role' => $data['role'],
            'department_id' => $data['department_id'] ?? null,
            'token_hash' => hash('sha256', $plainToken), 'status' => 'pending',
            'invited_by' => Auth::id(), 'expires_at' => now()->addDays(7),
        ]);
        $url = route('wellbeing.invitation.accept', ['token' => $plainToken]);
        try {
            Mail::raw("Anda diundang bergabung ke organisasi {$invitation->organization->name}.\n\nBuka tautan berikut setelah login ke aplikasi Wellbeing:\n{$url}\n\nTautan berlaku selama 7 hari.", function ($message) use ($data, $invitation) {
                $message->to($data['email'])->subject('Undangan bergabung - ' . $invitation->organization->name);
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->with('warning', 'Undangan tersimpan, tetapi email gagal dikirim. Periksa konfigurasi SMTP lalu kirim ulang.');
        }
        return back()->with('success', 'Undangan berhasil dikirim ke ' . $data['email'] . '.');
    }

    public function resend($id)
    {
        $membership = $this->adminMembership();
        $invitation = OrganizationInvitation::where('organization_id', $membership->organization_id)->findOrFail($id);
        abort_unless(in_array($invitation->status, ['pending', 'expired'], true), 422);
        $plainToken = Str::random(64);
        $invitation->update(['token_hash' => hash('sha256', $plainToken), 'status' => 'pending', 'expires_at' => now()->addDays(7)]);
        $url = route('wellbeing.invitation.accept', ['token' => $plainToken]);
        try {
            Mail::raw("Undangan organisasi Anda diperbarui. Buka tautan berikut setelah login:\n{$url}\n\nTautan berlaku 7 hari.", function ($message) use ($invitation) {
                $message->to($invitation->email)->subject('Pengiriman ulang undangan Wellbeing');
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->with('warning', 'Token diperbarui, tetapi email gagal dikirim. Periksa SMTP.');
        }
        return back()->with('success', 'Undangan berhasil dikirim ulang.');
    }

    public function cancel($id)
    {
        $membership = $this->adminMembership();
        $invitation = OrganizationInvitation::where('organization_id', $membership->organization_id)->findOrFail($id);
        if ($invitation->status === 'pending') $invitation->update(['status' => 'cancelled']);
        return back()->with('success', 'Undangan dibatalkan.');
    }

    public function acceptForm($token)
    {
        $invitation = OrganizationInvitation::where('token_hash', hash('sha256', $token))
            ->where('status', 'pending')->firstOrFail();
        abort_unless($invitation->expires_at->isFuture(), 410, 'Undangan sudah kedaluwarsa.');
        if (!Auth::check()) {
            return redirect()->route('wellbeing.login')->with('invitation_token', $token)->with('info', 'Silakan login menggunakan email yang menerima undangan.');
        }
        return view('wellbeing.invitation.accept', compact('invitation', 'token'));
    }

    public function accept(Request $request, $token)
    {
        abort_unless(Auth::check(), 401, 'Silakan login terlebih dahulu.');
        $invitation = OrganizationInvitation::where('token_hash', hash('sha256', $token))
            ->where('status', 'pending')->firstOrFail();
        abort_unless($invitation->expires_at->isFuture(), 410, 'Undangan sudah kedaluwarsa.');
        abort_unless(strtolower(Auth::user()->email) === strtolower($invitation->email), 403, 'Login menggunakan email yang menerima undangan.');
        OrganizationMember::updateOrCreate(
            ['organization_id' => $invitation->organization_id, 'user_id' => Auth::id()],
            ['department_id' => $invitation->department_id, 'role' => $invitation->role, 'status' => 'active', 'joined_at' => now()]
        );
        $invitation->update(['status' => 'accepted', 'accepted_at' => now()]);
        switch ($invitation->role) {
            case 'employee': return redirect()->route('wellbeing.employee.dashboard')->with('success', 'Undangan berhasil diterima.');
            case 'hr': return redirect()->route('wellbeing.hr.dashboard')->with('success', 'Undangan berhasil diterima.');
            default: return redirect()->route('wellbeing.admin.dashboard')->with('success', 'Undangan berhasil diterima.');
        }
    }
}
