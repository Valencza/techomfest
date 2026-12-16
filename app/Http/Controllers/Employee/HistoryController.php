<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    //
    public function index()
    {
        return view('wellbeing.employee.history.index');
    }

    public function show($id)
    {
        return view('wellbeing.employee.history.show', [
            'id' => $id
        ]);
    }
}
