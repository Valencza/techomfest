<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    //

    public function index()
    {
        return view('wellbeing.organization-admin.member.index');
    }
}
