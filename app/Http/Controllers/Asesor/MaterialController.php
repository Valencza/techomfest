<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Claims;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Feedback;
use App\Models\Soal;
use App\Models\UjianSoal;
use App\Models\Bacaan;
use App\Models\Materials;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class MaterialController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Materials::join('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->whereNull('lesson.deleted_at')
            ->orderBy('lesson.name_lesson', 'asc')
            ->select('materials.*', 'lesson.name_lesson');

        if (!empty($cari)) {
            $getData->where('materials.name', 'like', '%' . $cari . '%');
        }

        $getData = $getData->paginate(10);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.material";

        return view('page.asesor.material.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "asesor.material";
        $data['pLesson'] = Lesson::pluck('name_lesson', 'id')->toArray();

        return view('page.asesor.material.add', $data);
    }

    public function edit($idMaterials)
    {
        $getData = Materials::whereId($idMaterials)->first();

        $bacaan = DB::table('bacaan')
            ->where('id_material', $idMaterials)
            ->first();

        $data['data'] = $getData;
        $data['bacaan'] = $bacaan;
        $data['menu_aktif'] = "asesor.material";
        $data['lessons'] = Lesson::pluck('name_lesson', 'id')->toArray();

        return view('page.asesor.material.edit', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'name' => __('nama materials'),
                'lesson_id' => __('lesson'),
            ],
        ];

        $validatedData = request()->validate([
            'name' => 'required|max:255',
            'lesson_id' => 'required|exists:lesson,id,deleted_at,NULL',
            'type_challenge' => 'required',
            'bacaan' => 'required',
            'duration' => 'required|integer|min:1',
        ], [], $messages['attributes']);

        $materialId = Materials::insertGetId([
            'id_lesson' => $validatedData['lesson_id'],
            'name' => $validatedData['name'],
            'type_challenge' => $validatedData['type_challenge'],
            'created_at' => Carbon::now()
        ]);

        $lesson = Lesson::find($validatedData['lesson_id']);

        DB::table('bacaan')->insert([
            'id_lesson' => $lesson->id,
            'lesson' => $lesson->name_lesson,
            'id_material' => $materialId,
            'id_latihan' => null,
            'soal_bacaan' => $validatedData['bacaan'],
            'duration' => $validatedData['duration'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        return redirect()->route('asesor.material.index')->with('notif', __("material") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'name' => __('nama materials'),
                'lesson_id' => __('lesson'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'lesson_id' => 'required|exists:lesson,id,deleted_at,NULL',
            'name' => 'required|max:255',
            'type_challenge' => 'required',
            'bacaan' => 'required',
            'duration' => 'required|integer|min:1',
        ], [], $messages['attributes']);

        $material = Materials::findOrFail($validatedData['id']);
        $oldLessonId = (int) $material->id_lesson;
        $newLessonId = (int) $validatedData['lesson_id'];

        DB::transaction(function () use ($material, $validatedData, $oldLessonId, $newLessonId) {
            $material->update([
                'id_lesson' => $validatedData['lesson_id'],
                'name' => $validatedData['name'],
                'type_challenge' => $validatedData['type_challenge'],
                'updated_at' => Carbon::now(),
            ]);

            $cekBacaan = DB::table('bacaan')
                ->where('id_material', $material->id)
                ->first();

            if ($cekBacaan) {
                DB::table('bacaan')
                    ->where('id_material', $material->id)
                    ->update([
                        'soal_bacaan' => $validatedData['bacaan'],
                        'duration' => $validatedData['duration'],
                        'lesson' => Lesson::find($validatedData['lesson_id'])->name_lesson,
                        'updated_at' => Carbon::now(),
                    ]);
            } else {
                DB::table('bacaan')->insert([
                    'id_lesson' => $validatedData['lesson_id'],
                    'id_material' => $material->id,
                    'lesson' => Lesson::find($validatedData['lesson_id'])->name_lesson,
                    'id_latihan' => null,
                    'soal_bacaan' => $validatedData['bacaan'],
                    'duration' => $validatedData['duration'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            if ($oldLessonId !== $newLessonId) {
                $newLessonName = Lesson::where('id', $newLessonId)->value('name_lesson');
                $this->syncRelatedLessonDataByMaterial($material->id, $newLessonId, $newLessonName);
            }
        });

        return redirect()->route('asesor.material.index')->with('notif', __("material") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idMaterials)
    {
        $material = Materials::findOrFail($idMaterials);
        $claims = Claims::where('id_material', $idMaterials)->get();

        foreach ($claims as $claim) {
            Soal::where('id', $claim->id_latihan)->delete();
        }

        Feedback::where('id_material', $idMaterials)->delete();
        Grounds::where('id_material', $idMaterials)->delete();
        Warrants::where('id_material', $idMaterials)->delete();
        Bacaan::where('id_material', $idMaterials)->delete();
        UjianSoal::where('id_material', $idMaterials)->delete();
        Claims::where('id_material', $idMaterials)->delete();

        $material->delete();
        return redirect()->route('asesor.material.index')->with('notif', __("material") . " " . __("notification")["removed successfully"]);
    }

    private function getMaterialSoalIds($idMaterials)
    {
        return Claims::where('id_material', $idMaterials)
            ->pluck('id_latihan')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function syncRelatedLessonDataByMaterial($idMaterials, $newLessonId, $newLessonName = null)
    {
        $now = Carbon::now();

        Claims::query()
            ->where('id_material', $idMaterials)
            ->where('id_lesson', '>', 0)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Grounds::query()
            ->where('id_material', $idMaterials)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Warrants::query()
            ->where('id_material', $idMaterials)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Feedback::query()
            ->where('id_material', $idMaterials)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        $bacaanUpdate = [
            'id_lesson' => $newLessonId,
            'updated_at' => $now,
        ];

        if (!empty($newLessonName)) {
            $bacaanUpdate['lesson'] = $newLessonName;
        }

        Bacaan::query()
            ->where('id_material', $idMaterials)
            ->update($bacaanUpdate);

        $soalIds = $this->getMaterialSoalIds($idMaterials);
        if (!empty($soalIds)) {
            Soal::query()
                ->whereIn('id', $soalIds)
                ->update([
                    'lesson_id' => $newLessonId,
                    'updated_at' => $now,
                ]);
        }
    }
}
