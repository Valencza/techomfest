<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Title;
use Illuminate\Http\Request;

class TitleController extends Controller
{
    public function index() {
        $cari = request('q');

        $getData = Title::query();
        if (!empty($cari)) {
            $getData->where('title_name', 'like', '%'.$cari.'%');
        }

        $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.title.index', $data);
    }

    public function add()
    {
        //
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.title.add', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'title_name' => __('gamification.title name'),
            ],
        ];

        $validatedData = request()->validate([
            'title_name' => 'required',
        ], [], $messages['attributes']);

        $datatTitle = [
            'title_name' => $validatedData['title_name'],
        ];

        Title::insert($datatTitle);

        return redirect()->route('asesor.gamification.title.index')->with('notif', __("gamification.title") . " " . __("notification")["saved successfully"]);
    }

    public function edit($id)
    {
        $title = Title::find($id);

        $data['datas'] = $title;
        $data['menu_aktif'] = 'asesor.gamification';

        return view('page.asesor.gamification.title.edit', $data);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'title_name' => __('gamification.title name'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'title_name' => 'required',
        ], [], $messages['attributes']);

        $title = Title::find($validatedData['id']);

        $titleData = [
            'title_name' => $validatedData['title_name'],
        ];
        $title->update($titleData);

        return redirect()->route('asesor.gamification.title.index')->with('notif', __("gamification.title") . " " . __("notification")["edited successfully"]);
    }

    public function remove($id)
    {
        $title = Title::find($id);
        $title->delete();

        return redirect()->route('asesor.gamification.title.index')->with('notif', __("gamification.title") . " " . __("notification")["removed successfully"]);
    }
}
