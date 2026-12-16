<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    //

    public function index()
    {
        return view('wellbeing.hr.insight.insights');
    }
}
