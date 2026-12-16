<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    //

    public function index()
    {
        return view('wellbeing.employee.recommendation.index');
    }
}
