<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\User;
use App\Models\UjianPeserta;
use App\Models\UjianPesertaJawaban;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;
use App\Models\Profile;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;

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
        $data['menu_aktif'] = "admin.peserta";

        return view('page.admin.peserta.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "admin.peserta";

        return view('page.admin.peserta.add', $data);
    }

    public function edit($idUser)
    {
        $getData = User::whereId($idUser)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "admin.peserta";

        return view('page.admin.peserta.edit', $data);
    }

    public function insert(Request $request)
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'nim' => __('nim'),
                'level' => __('kelas'),
            ],
        ];

        // Validasi data
        $validatedData = request()->validate([
            'email' => 'email|required|unique:users',
            'nama' => 'required|max:255',
            'password' => 'required|min:6',
            'nim' => 'required|max:10',
            'level' => 'required',
        ], [], $messages['attributes']);

        // $pdata = [
        //     'email' => $validatedData['email'],
        //     'nama' => $validatedData['nama'],
        //     'password' => Hash::make($validatedData['password']),
        //     'nomor_induk' => $validatedData['nim'],
        //     'level' => $validatedData['level'],
        // ];

        $addUser = User::create([
            'email' => $validatedData['email'],
            'nama' => $validatedData['nama'],
            'password' => Hash::make($validatedData['password']),
            'nomor_induk' => $validatedData['nim'],
            'level' => $validatedData['level'],
        ]);

        // Profile::create([
        //     'user_id' => $addUser->id,
        //     'level_id' => 1,
        //     'avatar_id'=> 1,
        // ]);

        return redirect()->route('admin.peserta.index')->with('notif', __("siswa") . " " . __("notification")["saved successfully"]);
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
        return redirect()->route('admin.peserta.index')->with('notif', __("siswa") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idUser)
    {
        UjianPeserta::where('user_id', $idUser)->delete();
        UjianPesertaJawaban::where('ujian_user_id', $idUser)->delete();

        $remove = User::whereId($idUser)->delete();
        return redirect()->route('admin.peserta.index')->with('notif', __("siswa") . " " . __("notification")["removed successfully"]);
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

        return redirect()->route('admin.peserta.index');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ], [
            'file.required' => 'File is required. Please upload an Excel file.',
            'file.mimes' => 'Invalid file type. Please upload a file with .xls or .xlsx format.',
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
                return redirect()->back()->withErrors($errorMessages)->with('error', 'Some rows failed to import. Please check the errors.');
            }

            return redirect()->back()->with('notif', 'File berhasil diimpor.');
        } catch (QueryException $e) {
            if ($e->getCode() === '23000' && str_contains($e->getMessage(), 'Duplicate entry')) {
                preg_match("/Duplicate entry '(.+?)' for key/", $e->getMessage(), $matches);
                $duplicateEntry = isset($matches[1]) ? $matches[1] : 'Duplicate entry';
                return redirect()->back()->with('error', $duplicateEntry . ' already registered.');
            } elseif ($e->getCode() === '23000' && str_contains($e->getMessage(), 'cannot be null')) {
                preg_match("/Column '(.+?)' cannot be null/", $e->getMessage(), $matches);
                $nullColumn = isset($matches[1]) ? $matches[1] : 'Data';
                return redirect()->back()->with('error', $nullColumn . ' cannot be null.');
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            return redirect()->back()->withErrors($e->failures())->with('error', 'Validation failed. Please check the file.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
