<?php

namespace App\Http\Middleware\Wellbeing;
use App\Models\Wellbeing\OrganizationMember;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureWellbeingMember
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('wellbeing.login');
        }

        $membership = Auth::user()->activeWellbeingMembership();

        if (!$membership) {
            Auth::logout();

            return redirect()->route('wellbeing.login')
                ->withErrors([
                    'email' => 'Keanggotaan organisasi tidak aktif.',
                ]);
        }

        if (!empty($roles) && !in_array($membership->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
