<?php

namespace App\Http\Controllers\Wellbeing\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        return view('wellbeing.auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Undangan organisasi harus diproses sebelum pemeriksaan membership aktif.
        if ($request->session()->has('invitation_token')) {
            return redirect()->route('wellbeing.invitation.accept', ['token' => $request->session()->pull('invitation_token')]);
        }

        // Ambil keanggotaan aktif pengguna.
        $membership = Auth::user()->activeWellbeingMembership();

        if (!$membership) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun belum memiliki keanggotaan organisasi yang aktif.',
                ])
                ->onlyInput('email');
        }

        return $this->redirectByRole($membership->role);
    }

    /**
     * Mengarahkan pengguna berdasarkan role.
     */
    protected function redirectByRole($role)
    {
        switch ($role) {
            case 'employee':
                return redirect()->route('wellbeing.employee.dashboard');

            case 'hr':
                return redirect()->route('wellbeing.hr.dashboard');

            case 'admin':
                return redirect()->route('wellbeing.admin.dashboard');

            default:
                Auth::logout();

                return redirect()->route('wellbeing.login')
                    ->withErrors([
                        'email' => 'Role akun tidak dikenali.',
                    ]);
        }
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('wellbeing.login');
    }
}
