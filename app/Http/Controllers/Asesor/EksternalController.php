<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\InitTest;
use App\Models\Marsi;
use App\Models\Pretest;
use App\Models\Posttest;
use App\Models\Materials;
use Illuminate\Http\Request;
use App\Imports\InitTestImport;
use App\Imports\PretestImport;
use App\Imports\PosttestImport;
use App\Imports\MarsiImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Str;

class EksternalController extends Controller
{
    /**
     * Display a listing of the resource.A
     */
    public function index()
    {
        $cari = request('q');

        $query = InitTest::join('users', 'inittest.user_id', '=', 'users.id')
            ->orderBy('users.level', 'asc')
            ->orderBy('inittest.id', 'asc')
            ->select('inittest.*', 'users.nama', 'users.nomor_induk', 'users.email', 'users.level');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', '%' . $cari . '%')
                    ->orWhere('users.level', 'like', '%' . $cari . '%')
                    ->orWhere('users.nomor_induk', 'like', '%' . $cari . '%')
                    ->orWhere('users.email', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $query->paginate(25);

        $data['datas'] = $getResult;
        $data['menu_aktif'] = "asesor.eksternal";

        return view('page.asesor.eksternal.index', $data);
    }

    public function pretest()
    {
        $cari       = request('q');
        $materialId = request('material_id');

        $query = Pretest::join('users', 'pretest.user_id', '=', 'users.id')
            ->orderBy('users.level', 'asc')
            ->orderBy('pretest.id', 'asc')
            ->select('pretest.*', 'users.nama', 'users.nomor_induk', 'users.email', 'users.level');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', '%' . $cari . '%')
                    ->orWhere('users.level', 'like', '%' . $cari . '%')
                    ->orWhere('users.nomor_induk', 'like', '%' . $cari . '%')
                    ->orWhere('users.email', 'like', '%' . $cari . '%');
            });
        }

        if (!empty($materialId)) {
            $query->where('pretest.id_material', $materialId);
        }

        $data['datas']      = $query->paginate(25)->withQueryString();
        $data['materials']  = Materials::orderBy('name')->get();
        $data['menu_aktif'] = "asesor.eksternal.pretest";

        return view('page.asesor.eksternal.pretest', $data);
    }

    public function posttest()
    {
        $cari       = request('q');
        $materialId = request('material_id');

        $query = Posttest::join('users', 'posttest.user_id', '=', 'users.id')
            ->orderBy('users.level', 'asc')
            ->orderBy('posttest.id', 'asc')
            ->select('posttest.*', 'users.nama', 'users.nomor_induk', 'users.email', 'users.level');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', '%' . $cari . '%')
                    ->orWhere('users.level', 'like', '%' . $cari . '%')
                    ->orWhere('users.nomor_induk', 'like', '%' . $cari . '%')
                    ->orWhere('users.email', 'like', '%' . $cari . '%');
            });
        }

        if (!empty($materialId)) {
            $query->where('posttest.id_material', $materialId);
        }

        $data['datas']      = $query->paginate(25)->withQueryString();
        $data['materials']  = Materials::orderBy('name')->get();
        $data['menu_aktif'] = "asesor.eksternal.posttest";

        return view('page.asesor.eksternal.posttest', $data);
    }

    public function marsi()
    {
        $cari = request('q');

        $query = Marsi::join('users', 'marsi.user_id', '=', 'users.id')
            ->orderBy('users.level', 'asc') // ganti kelas → level
            ->orderBy('marsi.id', 'asc')
            ->select('marsi.*', 'users.nama', 'users.nomor_induk', 'users.email', 'users.level');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', '%' . $cari . '%')
                    ->orWhere('users.level', 'like', '%' . $cari . '%')
                    ->orWhere('users.nomor_induk', 'like', '%' . $cari . '%')
                    ->orWhere('users.email', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $query->paginate(25);

        $data['datas'] = $getResult;
        $data['menu_aktif'] = "asesor.eksternal.marsi";

        return view('page.asesor.eksternal.marsi', $data);
    }

    public function import()
    {
        $data['menu_aktif'] = "asesor.eksternal";
        return view('page.asesor.eksternal.importinittest', $data);
    }

    public function importProcess(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new InitTestImport, $request->file('file'));

            return redirect()->route('asesor.eksternal.index')
                ->with('notif', '<div class="alert alert-success">Data berhasil diimport!</div>');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('notif', '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>');
        }
    }

    public function downloadTemplate()
    {
        $filepath = public_path('templates/template_inittest.xlsx');
        return response()->download($filepath);
    }

    public function importPretest()
    {
        $data['menu_aktif'] = "asesor.eksternal.pretest";
        $data['materials']  = Materials::orderBy('name')->get();

        return view('page.asesor.eksternal.importpretest', $data);
    }

    public function importPretestProcess(Request $request)
    {
        $request->validate([
            'file'        => 'required|mimes:xlsx,xls,csv|max:2048',
            'id_material' => 'required|exists:materials,id',
        ]);

        try {
            Excel::import(new PretestImport($request->id_material), $request->file('file'));

            return redirect()->route('asesor.eksternal.pretest')
                ->with('notif', '<div class="alert alert-success">Data Pretest berhasil diimport!</div>');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('notif', '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>');
        }
    }

    public function downloadTemplatePretest()
    {
        $filepath = public_path('templates/template_pretest.xlsx');
        return response()->download($filepath);
    }

    public function importPosttest()
    {
        $data['menu_aktif'] = "asesor.eksternal.posttest";
        $data['materials']  = Materials::orderBy('name')->get();

        return view('page.asesor.eksternal.importposttest', $data);
    }

    public function importPosttestProcess(Request $request)
    {
        $request->validate([
            'file'        => 'required|mimes:xlsx,xls,csv|max:2048',
            'id_material' => 'required|exists:materials,id',
        ]);

        try {
            Excel::import(new PosttestImport($request->id_material), $request->file('file'));

            return redirect()->route('asesor.eksternal.posttest')
                ->with('notif', '<div class="alert alert-success">Data Posttest berhasil diimport!</div>');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('notif', '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>');
        }
    }

    public function downloadTemplatePosttest()
    {
        $filepath = public_path('templates/template_posttest.xlsx');
        return response()->download($filepath);
    }

    public function importMarsi()
    {
        $data['menu_aktif'] = "asesor.eksternal.marsi";
        return view('page.asesor.eksternal.importmarsi', $data);
    }

    // Tambahkan method baru ini
    public function importMarsiProcess(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new MarsiImport, $request->file('file'));

            return redirect()->route('asesor.eksternal.marsi')
                ->with('notif', '<div class="alert alert-success">Data MARSI berhasil diimport!</div>');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('notif', '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>');
        }
    }

    public function downloadTemplateMarsi()
    {
        $filepath = public_path('templates/template_marsi.xlsx');
        return response()->download($filepath);
    }
}
