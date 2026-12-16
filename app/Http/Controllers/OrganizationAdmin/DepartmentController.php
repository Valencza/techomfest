<?php

namespace App\Http\Controllers\OrganizationAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    //

    public function index()
    {
        return view('wellbeing.organization-admin.department.index');
    }
}
