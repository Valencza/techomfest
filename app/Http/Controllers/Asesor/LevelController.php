<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Title;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $cari = request('q');

        $getData = Level::orderBy('require_xp', 'asc')->orderBy('title_id', 'asc')->with('title');

        if (!empty($cari)) {
            $getData->where('level_name', 'LIKE', '%' . $cari . '%')
                    ->orWhere('require_xp', 'LIKE', '%' . $cari . '%')
                    ->orWhereHas('title', function ($query) use ($cari) {
                        $query->where('title_name', 'LIKE', '%' . $cari . '%');
                    });
        }

        $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.level.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        $data['titles'] = Title::all();
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.level.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function insert()
    {
        $messages = [
            'attributes' => [
                'level_name' => __('gamification.level name'),
                'title' => __("gamification.title"),
                "required_xp" => __("gamification.required XP"),
            ],
        ];

        $validatedData = request()->validate([
            'level_name' => 'required',
            'required_xp' => 'required|integer|min:0',
            'title' => 'required',
        ], [], $messages['attributes']);

        $dataLevel = [
            'level_name' => $validatedData['level_name'],
            'require_xp' => $validatedData['required_xp'],
            'title_id' => $validatedData['title'],
        ];

        Level::insert($dataLevel);

        return redirect()->route('asesor.gamification.level.index')->with('notif', __("gamification.level") . " " . __("notification")["saved successfully"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $level = Level::find($id);

        $data['datas'] = $level;
        $data['titles'] = Title::all();
        $data['menu_aktif'] = 'asesor.gamification';

        return view('page.asesor.gamification.level.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $messages = [
            'attributes' => [
                'level_name' => __('gamification.level name'),
                'title' => __("gamification.title"),
                "required_xp" => __("gamification.required XP"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'level_name' => 'required',
            'required_xp' => 'required|integer|min:0',
            'title' => 'required',
        ], [], $messages['attributes']);

        $level = Level::find($validatedData['id']);

        $levelData = [
            'level_name' => $validatedData['level_name'],
            'require_xp' => $validatedData['required_xp'],
            'title' => $validatedData['title'],
        ];

        $level->update($levelData);

        return redirect()->route('asesor.gamification.level.index')->with('notif', __("gamification.level") . " " . __("notification")["edited successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($id)
    {
        $level = Level::find($id);
        $level->delete();

        return redirect()->route('asesor.gamification.level.index')->with('notif', __("gamification.level") . " " . __("notification")["removed successfully"]);
    }
}
