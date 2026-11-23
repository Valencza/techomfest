<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bacaan;
use App\Models\Claims;
use App\Models\Feedback;
use App\Models\Grounds;
use App\Models\Lesson;
use App\Models\Materials;
use App\Models\Soal;
use App\Models\UjianSoal;
use App\Models\Warrants;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class MaterialController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Materials::withTrashed()->leftJoin('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->orderBy('lesson.name_lesson', 'asc')
            ->select('materials.*', 'lesson.name_lesson');

        if (!empty($cari)) {
            $getData->where('materials.name', 'like', '%' . $cari . '%');
        }

        $getData = $getData->paginate(10);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "admin.material";

        return view('page.admin.material.index', $data);
    }


    public function add()
    {
        $data['menu_aktif'] = "admin.material";
        $data['pLesson'] = Lesson::withTrashed()->pluck('name_lesson', 'id')->toArray();

        return view('page.admin.material.add', $data);
    }

    public function edit($idMaterials)
    {
        $getData = Materials::withTrashed()->whereId($idMaterials)->first();

        $bacaan = DB::table('bacaan')
            ->where('id_material', $idMaterials)
            ->first();

        $data['data'] = $getData;
        $data['bacaan'] = $bacaan;
        $data['menu_aktif'] = "admin.material";
        $data['lessons'] = Lesson::withTrashed()->pluck('name_lesson', 'id')->toArray();

        return view('page.admin.material.edit', $data);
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
            'lesson_id' => 'required',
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

        return redirect()->route('admin.material.index')
            ->with('notif', __("material") . " " . __("notification")["saved successfully"]);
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
            'lesson_id' => 'required|exists:lesson,id',
            'name' => 'required|max:255',
            'type_challenge' => 'required',
            'bacaan' => 'required',
            'duration' => 'required|integer|min:1',
        ], [], $messages['attributes']);

        $material = Materials::withTrashed()->findOrFail($validatedData['id']);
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
                        'lesson' => Lesson::find($validatedData['lesson_id'])->name_lesson, // 🔥 tambahan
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
                $newLessonName = Lesson::withTrashed()->where('id', $newLessonId)->value('name_lesson');
                $this->syncRelatedLessonDataByMaterial($material->id, $newLessonId, $newLessonName);
            }
        });

        return redirect()->route('admin.material.index')->with('notif', __("material") . " " . __("notification")["edited successfully"]);
    }

    public function toggleActive($idMaterials)
    {
        $material = Materials::withTrashed()->findOrFail($idMaterials);

        if ($material->trashed()) {
            DB::transaction(function () use ($material) {
                $this->restoreParentLessonForMaterial($material);
                $material->restore();
                $this->restoreRelatedMaterialData($material->id);
            });

            return redirect()->route('admin.material.index')->with('notif', __("material") . " berhasil diaktifkan kembali.");
        }

        DB::transaction(function () use ($material) {
            $this->softDeleteRelatedMaterialData($material->id);
            $material->delete();
        });

        return redirect()->route('admin.material.index')->with('notif', __("material") . " " . __("notification")["removed successfully"] . " (soft delete)");
    }

    public function destroy($idMaterials)
    {
        $material = Materials::findOrFail($idMaterials);

        DB::transaction(function () use ($material) {
            $this->softDeleteRelatedMaterialData($material->id);
            $material->delete();
        });

        return redirect()->route('admin.material.index')->with('notif', __("material") . " " . __("notification")["removed successfully"] . " (soft delete)");
    }

    public function forceDestroy($idMaterials)
    {
        $material = Materials::withTrashed()->findOrFail($idMaterials);

        DB::transaction(function () use ($material) {
            $this->forceDeleteRelatedMaterialData($material->id);
            $material->forceDelete();
        });

        return redirect()->route('admin.material.index')->with('notif', __("material") . " berhasil dihapus permanen.");
    }

    private function softDeleteRelatedMaterialData($idMaterials)
    {
        $soalIds = $this->getMaterialSoalIds($idMaterials);

        UjianSoal::where('id_material', $idMaterials)->delete();

        $this->scopeByMaterial(Feedback::query(), $idMaterials)->delete();
        $this->scopeByMaterial(Grounds::query(), $idMaterials)->delete();
        $this->scopeByMaterial(Warrants::query(), $idMaterials)->delete();
        $this->scopeByMaterial(Bacaan::query(), $idMaterials)->delete();
        $this->scopeByMaterial(Claims::query(), $idMaterials)->delete();

        if (!empty($soalIds)) {
            Soal::whereIn('id', $soalIds)->delete();
        }
    }

    private function restoreRelatedMaterialData($idMaterials)
    {
        if (Schema::hasColumn('ujian_soal', 'deleted_at')) {
            UjianSoal::onlyTrashed()->where('id_material', $idMaterials)->restore();
        }

        $this->scopeByMaterial(Feedback::onlyTrashed(), $idMaterials)->restore();
        $this->scopeByMaterial(Grounds::onlyTrashed(), $idMaterials)->restore();
        $this->scopeByMaterial(Warrants::onlyTrashed(), $idMaterials)->restore();
        $this->scopeByMaterial(Bacaan::onlyTrashed(), $idMaterials)->restore();
        $this->scopeByMaterial(Claims::onlyTrashed(), $idMaterials)->restore();

        $soalIds = $this->getMaterialSoalIds($idMaterials, true);
        if (!empty($soalIds)) {
            Soal::onlyTrashed()->whereIn('id', $soalIds)->restore();
        }
    }

    private function restoreParentLessonForMaterial(Materials $material)
    {
        if (empty($material->id_lesson)) {
            return;
        }

        $lesson = Lesson::withTrashed()->where('id', $material->id_lesson)->first();

        if ($lesson && $lesson->trashed()) {
            $lesson->restore();
        }
    }

    private function forceDeleteRelatedMaterialData($idMaterials)
    {
        $claimIds = $this->getMaterialClaimIds($idMaterials, true);
        $soalIds = $this->getMaterialSoalIds($idMaterials, true);

        $this->deleteRelatedUjianSoalRows($idMaterials, $claimIds, $soalIds);

        $this->scopeByMaterial(Feedback::withTrashed(), $idMaterials)->forceDelete();
        $this->scopeByMaterial(Grounds::withTrashed(), $idMaterials)->forceDelete();
        $this->scopeByMaterial(Warrants::withTrashed(), $idMaterials)->forceDelete();
        $this->scopeByMaterial(Bacaan::withTrashed(), $idMaterials)->forceDelete();
        $this->scopeByMaterial(Claims::withTrashed(), $idMaterials)->forceDelete();

        if (!empty($soalIds)) {
            Soal::withTrashed()->whereIn('id', $soalIds)->forceDelete();
        }
    }

    private function deleteRelatedUjianSoalRows($idMaterials, array $claimIds, array $soalIds)
    {
        $canDeleteByMaterial = Schema::hasColumn('ujian_soal', 'id_material');
        $canDeleteByClaim = Schema::hasColumn('ujian_soal', 'claims_id') && !empty($claimIds);
        $canDeleteBySoal = Schema::hasColumn('ujian_soal', 'soal_id') && !empty($soalIds);

        if (!$canDeleteByMaterial && !$canDeleteByClaim && !$canDeleteBySoal) {
            return;
        }

        $ujianSoalQuery = Schema::hasColumn('ujian_soal', 'deleted_at')
            ? UjianSoal::withTrashed()
            : UjianSoal::query();

        $ujianSoalQuery->where(function ($query) use ($canDeleteByMaterial, $idMaterials, $canDeleteByClaim, $claimIds, $canDeleteBySoal, $soalIds) {
            if ($canDeleteByMaterial) {
                $query->orWhere('id_material', $idMaterials);
            }

            if ($canDeleteByClaim) {
                $query->orWhereIn('claims_id', $claimIds);
            }

            if ($canDeleteBySoal) {
                $query->orWhereIn('soal_id', $soalIds);
            }
        });

        if (Schema::hasColumn('ujian_soal', 'deleted_at')) {
            $ujianSoalQuery->forceDelete();
            return;
        }

        $ujianSoalQuery->delete();
    }

    private function getMaterialClaimIds($idMaterials, $includeTrashed = false)
    {
        $query = Claims::query()->where('id_material', $idMaterials);

        if ($includeTrashed) {
            $query->withTrashed();
        }

        return $query->pluck('id')->all();
    }

    private function getMaterialSoalIds($idMaterials, $includeTrashed = false)
    {
        $query = Claims::query()->where('id_material', $idMaterials);

        if ($includeTrashed) {
            $query->withTrashed();
        }

        return $query->pluck('id_latihan')->filter()->unique()->values()->all();
    }

    private function syncRelatedLessonDataByMaterial($idMaterials, $newLessonId, $newLessonName = null)
    {
        $now = Carbon::now();

        Claims::withTrashed()
            ->where('id_material', $idMaterials)
            ->where('id_lesson', '>', 0)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Grounds::withTrashed()
            ->where('id_material', $idMaterials)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Warrants::withTrashed()
            ->where('id_material', $idMaterials)
            ->update([
                'id_lesson' => $newLessonId,
                'updated_at' => $now,
            ]);

        Feedback::withTrashed()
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

        Bacaan::withTrashed()
            ->where('id_material', $idMaterials)
            ->update($bacaanUpdate);

        $soalIds = $this->getMaterialSoalIds($idMaterials, true);
        if (!empty($soalIds)) {
            Soal::withTrashed()
                ->whereIn('id', $soalIds)
                ->update([
                    'lesson_id' => $newLessonId,
                    'updated_at' => $now,
                ]);
        }
    }

    private function scopeByMaterial($query, $idMaterials)
    {
        return $query->where('id_material', $idMaterials);
    }
}
