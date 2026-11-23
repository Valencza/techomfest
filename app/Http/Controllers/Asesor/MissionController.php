<?php

namespace App\Http\Controllers\Asesor;

use App\Models\Materials;
use App\Models\Mission;
use App\Http\Controllers\Controller;
use App\Models\Level;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MissionController extends Controller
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

        $getData = Mission::with('material')->orderBy('material_id', 'asc');

        if (!empty($cari)) {
            $getData->whereHas('material', function ($query) use ($cari) {
                $query->where('name', 'like', '%'.$cari.'%')
                ->orWhere('mission_description', 'like', '%'.$cari.'%')
                ->orWhere('point', 'like', '%'.$cari.'%');
            });
        }

        $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.mission.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        //
        $data['menu_aktif'] = 'asesor.gamification';
        $data['materials'] = Materials::where('type_challenge', 'reguler')->pluck('name', 'id')->toArray();
        return view('page.asesor.gamification.mission.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function insert()
    {
        $messages = [
            'attributes' => [
                'mission_description' => __('gamification.mission description'),
                "material_id" => __("gamification.materials"),
                "point" => __("gamification.point"),
            ],
        ];

        $validatedData = request()->validate([
            'mission_description' => [
                'required',
                'regex:/\b\d+\s?(seconds|steps|detik|menit|langkah)\b/i'
            ],
            'material_id' => 'required|exists:materials,id',
            'point' => 'required|numeric|min:1',
        ], [], $messages['attributes']);

        $dataMission = [
            'mission_description' => $validatedData['mission_description'],
            'material_id' => $validatedData['material_id'],
            'point' => $validatedData['point'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        Mission::insert($dataMission);

        return redirect()->route('asesor.gamification.mission.index')->with('notif', __("gamification.mission") . " " . __("notification")["saved successfully"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Mission  $mission
     * @return \Illuminate\Http\Response
     */
    public function show(Mission $mission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Mission  $mission
     * @return \Illuminate\Http\Response
     */
    public function edit($mission)
    {
        //
        $findMission = Mission::find($mission);

        $data['menu_aktif'] = 'asesor.gamification';
        $data['mission'] = $findMission;
        $data['materials'] = Materials::where("type_challenge", 'reguler')->pluck('name', 'id')->toArray();
        return view('page.asesor.gamification.mission.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Mission  $mission
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $messages = [
            'attributes' => [
                'mission_description' => __('gamification.mission description'),
                "material_id" => __("material"),
                "point" => __("gamification.point"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'mission_description' => [
                'required',
                'regex:/\b\d+\s?(seconds|steps|detik|menit|langkah)\b/i'
            ],
            'material_id' => 'required|exists:materials,id',
            'point' => 'required|numeric|min:1',
        ], [], $messages['attributes']);

        $updateMission = [
            'mission_description' => $validatedData['mission_description'],
            'material_id' => $validatedData['material_id'],
            'point' => $validatedData['point'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        $findMission = Mission::find($validatedData['id']);
        $findMission->update($updateMission);

        return redirect()->route('asesor.gamification.mission.index')->with('notif', __("gamification.mission") . " " . __("notification")["edited successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Mission  $mission
     * @return \Illuminate\Http\Response
     */
    public function remove($mission)
    {
        //
        $findMission = Mission::find($mission);
        $findMission->delete();

        return redirect()->route('asesor.gamification.mission.index')->with('notif', __("gamification.mission") . " " . __("notification")["removed successfully"]);
    }
}
