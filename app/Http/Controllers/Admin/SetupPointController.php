<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SetupPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SetupPointController extends Controller
{
    public function index() {
        $cari = request('q');

        $getData = SetupPoint::orderBy('point', 'desc');

        if (!empty($cari)) {
            $getData->where('type', 'like', '%'.$cari.'%')
                ->orWhere('point', 'like', '%'.$cari.'%')
                ->orWhere('requirements_value', 'like', '%'.$cari.'%');
        }

        $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.setup-point.index', $data);
    }

    public function add() {
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.setup-point.add', $data);
    }

    public function insert() {
        $messages = [
            'attributes' => [
                'type' => __('gamification.point type'),
                'requirement_value' => __("gamification.rules"),
                'point'=> __("gamification.point")
            ],
        ];

        $validatedData = request()->validate([
            'type' => 'required',
            'operator' => 'required',
            'requirement_value' => 'required|numeric|min:0',
            'point' => 'required|numeric|min:0|max:10'
        ], [], $messages['attributes']);

        SetupPoint::insert([
            'type' => $validatedData["type"],
            'operator' => $validatedData["operator"],
            'requirements_value' => $validatedData["requirement_value"],
            'point' => $validatedData["point"],
        ]);

        return redirect()->route('admin.gamification.setup-point.index')->with('notif', __("gamification.setup poin") . " " . __("notification")["saved successfully"]);
    }

    public function edit($id)
    {
        //
        $find = SetupPoint::where('id', $id)->first();

        $data['menu_aktif'] = 'admin.gamification';
        $data['datas'] = $find;
        return view('page.admin.gamification.setup-point.edit', $data);
    }

    public function update(){
        $messages = [
            'attributes' => [
                'type' => __('gamification.point type'),
                'requirement_value' => __("gamification.rules"),
                'point'=> __("gamification.point")
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'type' => 'required',
            'operator' => 'required',
            'requirement_value' => 'required|numeric|min:0',
            'point' => 'required|numeric|min:0|max:10'
        ], [], $messages['attributes']);

        $find = SetupPoint::where('id', $validatedData['id'])->first();

        $find->update([
            'type' => $validatedData["type"],
            'operator' => $validatedData["operator"],
            'requirements_value' => $validatedData["requirement_value"],
            'point' => $validatedData["point"],
        ]);

        return redirect()->route('admin.gamification.setup-point.index')->with('notif', __("gamification.setup poin") . " " . __("notification")["edited successfully"]);
    }

    public function remove($id) {
        $find = SetupPoint::where('id', $id)->delete();

        return redirect()->route('admin.gamification.setup-point.index')->with('notif', __("gamification.setup poin") . " " . __("notification")["removed successfully"]);

    }
}
