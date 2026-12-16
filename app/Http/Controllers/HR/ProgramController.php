<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    //

    public function index()
    {
        return view('wellbeing.hr.program.programs');
    }

    public function store()
    {
        // Program creation will be implemented later.
    }
}
