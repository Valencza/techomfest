<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $cari = request('q');

        $getData = User::whereIn('level', ['1', '2'])->orderBy('level', 'asc');
        if (!empty($cari)) {
            $getData->where('nama', 'like', '%'.$cari.'%');
            $getData->orWhere('email', 'like', '%'.$cari.'%');
        }

        $getData = $getData->paginate(100);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "admin.user";

        return view('page.admin.user.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "admin.user";

        return view('page.admin.user.add', $data);
    }

    public function edit($idUser)
    {
        $getData = User::whereId($idUser)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "admin.user";

        return view('page.admin.user.edit', $data);
    }

    public function insert(Request $request)
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'level' => __('level'),
            ],
        ];

        $validatedData = request()->validate([
            'email' => 'email|required|unique:users',
            'nama' => 'required|max:255',
            'level' => 'required',
            'password' => 'required|min:6',
        ], [], $messages['attributes']);

        $pdata = [
            'email' => $validatedData['email'],
            'nama' => $validatedData['nama'],
            'level' => $validatedData['level'],
            'nomor_induk' => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'password'=> Hash::make($validatedData['password'])
        ];

        User::insert($pdata);

        return redirect()->route('admin.user.index')->with('notif', __("user application") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'nama' => __('nama'),
                'password' => __('password'),
                'level' => __('level'),
            ],
        ];

        $validatedData = request()->validate([
            'nama' => 'required|max:255',
            'level' => 'required',
            'password' => 'nullable|min:6',
        ], [], $messages['attributes']);

        $update = [
            'nama'=>request('nama'),
            'level'=>request('level'),
        ];

        if (strlen(request('password')) > 5) {
            $update['password'] = Hash::make($validatedData['password']);

        }

        User::whereId(request('id'))->update($update);

        return redirect()->route('admin.user.index')->with('notif', __("user application") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idUser)
    {
        $remove = User::whereId($idUser)->delete();
        return redirect()->route('admin.user.index')->with('notif', __("user application") . " " . __("notification")["removed successfully"]);
    }
}
