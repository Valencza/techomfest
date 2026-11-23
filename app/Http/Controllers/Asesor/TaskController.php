<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Claims;
use App\Models\Level;
use App\Models\Materials;
use App\Models\SetupPoint;
use App\Models\Task;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianSoal;
use App\Models\UserTask;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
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

        $getData = Task::with('material', 'claim')->orderBy('material_id', 'asc')->orderBy('claim_id', 'asc');

        if (!empty($cari)) {
            $getData->whereHas('material', function ($query) use ($cari) {
                $query->where('task_description', 'like', '%'.$cari.'%')
                    ->orWhere('name', 'like', '%'.$cari.'%');
            });
        }

        $getData = $getData->paginate(100);

        $data['datas'] = $getData;
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.task.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function add()
    {
        $data['materials'] = Materials::where('type_challenge', 'reguler')->pluck('name', 'id')->toArray();
        $data['claims'] = Claims::all();
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.task.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function insert(Request $request)
    {
        $messages = [
            'attributes' => [
                "material_id" => __("material"),
                "claim_id" => __("material"),
                "task_description" => __("gamification.task description"),
                'point' => __("gamification.point"),
            ],
        ];

        $validatedData = request()->validate([
            'material_id' => 'required',
            'claim_id' => 'required',
            'task_description' => [
                'required',
                'regex:/\b\d+\s?(seconds|steps|detik|menit|langkah)\b/i'
            ],
            'point' => 'required|numeric|min:1',
        ], [], $messages['attributes']);

        $dataTask = Task::create([
            'material_id' => $validatedData['material_id'],
            'claim_id' => $validatedData['claim_id'],
            'task_description' => $validatedData['task_description'],
            'point' => $validatedData['point'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->route('asesor.gamification.task.index')->with('notif', __("gamification.task") . " " . __("notification")["saved successfully"]);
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
        //
        $findTask = Task::find($id);

        $data['task'] = $findTask;
        $data['materials'] = Materials::where('type_challenge', 'reguler')->pluck('name', 'id')->toArray();
        $data['claims'] = Claims::all();
        $data['menu_aktif'] = 'asesor.gamification';
        return view('page.asesor.gamification.task.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update()
    {
        $messages = [
            'attributes' => [
                "material_id" => __("material"),
                "claim_id" => __("material"),
                "task_description" => __("gamification.task description"),
                'point' => __("gamification.point"),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'material_id' => 'required',
            'claim_id' => 'required',
            'task_description' => [
                'required',
                'regex:/\b\d+\s?(seconds|steps|detik|menit|langkah)\b/i'
            ],
            'point' => 'required|numeric|min:1',
        ], [], $messages['attributes']);

        $updateTask = [
            'task_description' => $validatedData['task_description'],
            'material_id' => $validatedData['material_id'],
            'claim_id' => $validatedData['claim_id'],
            'point' => $validatedData['point'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        $findTask = Task::find($validatedData['id']);
        $findTask->update($updateTask);

        return redirect()->route('asesor.gamification.task.index')->with('notif', __("gamification.task") . " " . __("notification")["edited successfully"]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function remove($id)
    {
        $findTask = Task::find($id);
        $findTask->delete();

        return redirect()->route('asesor.gamification.task.index')->with('notif', __("gamification.task") . " " . __("notification")["removed successfully"]);
    }
}
