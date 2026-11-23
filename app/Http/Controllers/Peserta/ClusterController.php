<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cluster;

class ClusterController extends Controller
{
    public function index()
    {
        // $getDatas = Cluster::paginate(25);
        $menu_aktif = "peserta.dashboard";
        // dd($test);
        return view('page.dashboard', compact('menu_aktif'));
    }
}
