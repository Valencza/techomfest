<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Materials;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianSoal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BattleExamController extends Controller
{
    public function index()
    {
        $cari = request('q');

        $getData = Ujian::orderBy('id', 'asc')
            ->where('gamification', 1)
            ->whereNotNull('battle_exam')
            ->select(
                'ujian.*',
            );

        if (!empty($cari)) {
            $getData->where('nama_ujian', 'like', '%' . $cari . '%');
        }

        $getData = $getData->paginate(100);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.index', $data);
    }

    public function add()
    {
        $getMaterial = Materials::where('type_challenge', '!=', 'reguler')
            ->pluck('name', 'id')
            ->toArray();

        $data['materials'] = $getMaterial;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.add', $data);
    }

    public function edit($id)
    {
        $getData = Ujian::whereId($id)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.edit', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'nama_ujian' => __('nama experiment'),
                'waktu' => __('waktu pengerjaan'),
            ],
        ];

        $validatedData = request()->validate([
            'nama_ujian' => 'required|max:255',
            'waktu' => 'numeric|max:120|min:0',
            'player_criteria' => 'required',
            'player_count' => 'required',
        ], [], $messages['attributes']);

        $ujian = Ujian::insert([
            'nama_ujian' => $validatedData['nama_ujian'],
            'waktu' => request("waktu") ? $validatedData['waktu'] : 0,
            'status' => 1,
            'type_latihan' => 0,
            'gamification' => 1,
            // 'battle_start' => request('battle_start'),
            'battle_exam' => request('player_criteria') . '_' . request('player_count'),
            'created_at' => Carbon::now()
        ]);

        return redirect()->route('asesor.gamification.battle-exam.index')->with('notif', "Battle Exam " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'nama_ujian' => __('nama experiment'),
                'waktu' => __('waktu pengerjaan'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'nama_ujian' => 'required|max:255',
            'waktu' => 'numeric|max:120|min:0',
            'player_criteria' => 'required',
            'player_count' => 'required',
        ], [], $messages['attributes']);

        Ujian::whereId($validatedData['id'])->update([
            'nama_ujian' => $validatedData['nama_ujian'],
            'waktu' => request("waktu") ? $validatedData['waktu'] : 0,
            'status' => 1,
            'type_latihan' => 0,
            'gamification' => 1,
            // 'battle_start' => request('battle_start'),
            'battle_exam' => request('player_criteria') . '_' . request('player_count'),
            'created_at' => Carbon::now()
        ]);

        return redirect()->route('asesor.gamification.battle-exam.index')->with('notif', "Battle Exam " . __("notification")["edited successfully"]);
    }

    public function detil($id)
    {
        $getData = Ujian::whereId($id)->first();
        $getMaterial = UjianSoal::where('ujian_id', $id)->with('materials')->first();

        $data['data'] = $getData;
        $data['type'] = 'battle_exam';
        $data['ujianSoal'] = $getMaterial;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.detil', $data)->with('battleExam', true);
    }

    public function addMaterials($id)
    {
        $getData = Ujian::whereId($id)->first();
        $data['data'] = $getData;

        $usedMaterialIds = UjianSoal::where('ujian_id', $id)
            ->pluck('id_material')
            ->toArray();

        $usedMaterialNames = Materials::whereIn('id', $usedMaterialIds)
            ->pluck('name')
            ->unique();

        $getDataSoal = Materials::whereNotIn('id', $usedMaterialIds)
            ->whereNotIn('name', $usedMaterialNames)
            ->whereIn('id', function ($query) {
                $query->select('id_material')
                    ->from('claims')
                    ->whereNull('deleted_at');
            })
            ->where('type_challenge', '!=', 'reguler')
            ->orderBy('id', 'asc')
            ->get();

        $dataSoalsWithLessons = $getDataSoal->map(function ($material) {
            $lesson = Lesson::select('name_lesson', 'created_at')->find($material->id_lesson);
            $material->name .= ' (' . ucwords(str_replace('_', ' ', $material->type_challenge)) . ')';
            $material->lesson_name = $lesson ? $lesson->name_lesson : null;
            $material->lesson_created_at = $lesson ? $lesson->created_at : null;
            return $material;
        });

        $data['dataSoals'] = $dataSoalsWithLessons;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.ujian.soal_add', $data);
    }
}
