<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Imports\UsersImport;
use App\Models\Peserta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class PesertaController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = User::whereNotIn('level', ['1', '2'])
        ->when($cari, function($query, $cari) {
            return $query->where(function($query) use ($cari) {
                $query->where('nama', 'like', '%'.$cari.'%')
                    ->orWhere('email', 'like', '%'.$cari.'%')
                    ->orWhere('nomor_induk', 'like', '%'.$cari.'%')
                    ->orWhere('level', 'like', '%'.$cari.'%');
            });
        })
        ->orderBy('level', 'asc')
        ->orderBy('id', 'asc')
        ->get();

        // $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.peserta";

        return view('page.asesor.peserta.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "asesor.peserta";

        return view('page.asesor.peserta.add', $data);
    }

    public function edit($idUser)
    {
        $getData = User::whereId($idUser)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "asesor.peserta";

        return view('page.asesor.peserta.edit', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'nim' => __('nim'),
                'level' => __('kelas'),
            ],
        ];

        $validatedData = request()->validate([
            'email' => 'email|required|unique:users',
            'nama' => 'required|max:255',
            'password' => 'required',
            'nim' => 'required|max:10',
            'level' => 'required',
        ], [], $messages['attributes']);

        $pdata = [
            'email' => $validatedData['email'],
            'nama' => $validatedData['nama'],
            'password' => Hash::make($validatedData['password']),
            'nomor_induk' => $validatedData['nim'],
            'level' => $validatedData['level'],
        ];

        User::insert($pdata);

        return redirect()->route('asesor.peserta.index')->with('notif', __("siswa") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'nim' => __('nim'),
                'level' => __('kelas'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'nama' => 'required|max:255',
            'nim' => 'required|max:10',
            'password' => 'nullable|min:6',
            'level' => 'required',
        ], [], $messages['attributes']);

        $update = [
            'nama'=>$validatedData['nama'],
            'nomor_induk'=>$validatedData['nim'],
            'level' => $validatedData['level'],
        ];

        if (strlen(request('password')) > 5) {
            $update['password'] = Hash::make($validatedData['password']);
        }

        User::whereId(request('id'))->update($update);

        return redirect()->route('asesor.peserta.index')->with('notif', __("siswa") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idUser)
    {
        $remove = User::whereId($idUser)->delete();
        return redirect()->route('asesor.peserta.index')->with('notif', __("siswa") . " " . __("notification")["removed successfully"]);
    }

    public function insertAdmin($idUser)
    {
        $getPeserta = Peserta::whereId($idUser)
        ->first();

        if ($getPeserta) {
            $insertToAdmin = User::insert([
                'name'=>$getPeserta->name,
                'email'=>$getPeserta->email,
                'password'=> Hash::make('peserta123!'),
                'created_at'=> Carbon::now(),
                'level'=>3,
            ]);
        }

        return redirect()->route('asesor.peserta.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ], [
             'file.required' => __("file_required"),
            'file.mimes' => __("file_mimes"),
        ]);

        try {
            $import = new UsersImport;
            Excel::import($import, $request->file('file'));

            $failures = $import->getFailures();
            if (!empty($failures)) {
                $errorMessages = [];
                foreach ($failures as $failure) {
                    $errorMessages[] = "Row {$failure['row']}, {$failure['attribute']}: " . implode(', ', $failure['errors']);
                }
                return redirect()->back()->withErrors($errorMessages)->with('error', __("some_rows_failed"));
            }

            return redirect()->back()->with('notif', __("file_imported_success"));
        } catch (QueryException $e) {
            if ($e->getCode() === '23000' && str_contains($e->getMessage(), 'Duplicate entry')) {
                preg_match("/Duplicate entry '(.+?)' for key/", $e->getMessage(), $matches);
                $duplicateEntry = isset($matches[1]) ? $matches[1] : __("duplicate_entry_registered");
                return redirect()->back()->with('error', $duplicateEntry . ' already registered.');
            } elseif ($e->getCode() === '23000' && str_contains($e->getMessage(), 'cannot be null')) {
                preg_match("/Column '(.+?)' cannot be null/", $e->getMessage(), $matches);
                $nullColumn = isset($matches[1]) ? $matches[1] : __("column_cannot_be_null");
                return redirect()->back()->with('error', $nullColumn);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            return redirect()->back()->withErrors($e->failures())->with('error', __("failed_validation"));
        } catch (Exception $e) {
            return redirect()->back()->with('error', __('error_occurred', ['message' => $e->getMessage()]));
        }
    }

}
