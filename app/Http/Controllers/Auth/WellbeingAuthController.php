<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WellbeingAuthController extends Controller
{
    //
    public function login()
    {
        return view('wellbeing.auth.login');
    }

    public function authenticate(Request $request)
    {
        // Autentikasi akan dibuat pada tahap berikutnya.
    }

    public function logout()
    {
        // Logout akan dibuat pada tahap berikutnya.
    }
}
