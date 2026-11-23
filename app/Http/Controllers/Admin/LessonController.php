<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Claims;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Feedback;
use App\Models\Soal;
use App\Models\UjianSoal;
use App\Models\Materials;
use App\Models\Bacaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LessonController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Lesson::withTrashed()->orderBy('id', 'asc')
        ->select(
            'lesson.*',
        );

        if (!empty($cari)) {
            $getData->where('name_lesson', 'like', '%'.$cari.'%');
        }

        $getData = $getData->paginate(10);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "admin.lesson";

        return view('page.admin.lesson.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "admin.lesson";

        return view('page.admin.lesson.add', $data);
    }

    public function edit($idLesson)
    {
        $getData = Lesson::withTrashed()->whereId($idLesson)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "admin.lesson";

        return view('page.admin.lesson.edit', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'name' => __('nama lesson'),
            ],
        ];

        $validatedData = request()->validate([
            'name' => 'required|max:255',
        ], [], $messages['attributes']);

        $pdata = [
            'name_lesson' => $validatedData['name'],
            'created_at'=>Carbon::now()
        ];

        Lesson::insert($pdata);

        return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'name' => __('nama lesson'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'name' => 'required|max:255',
        ], [], $messages['attributes']);

        $update = [
            'name_lesson'=>$validatedData['name'],
            'updated_at'=>Carbon::now()
        ];

        Lesson::whereId($validatedData['id'])
        ->update($update);

        return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " " . __("notification")["edited successfully"]);
    }

    public function toggleActive($idLesson)
    {
        $lesson = Lesson::withTrashed()->findOrFail($idLesson);

        if ($lesson->trashed()) {
            DB::transaction(function () use ($lesson) {
                $lesson->restore();
                $this->restoreRelatedLessonData($lesson->id);
            });

            return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " berhasil diaktifkan kembali.");
        }

        DB::transaction(function () use ($lesson) {
            $this->softDeleteRelatedLessonData($lesson->id);
            $lesson->delete();
        });

        return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " " . __("notification")["removed successfully"] . " (soft delete)");
    }

    public function destroy($idLesson)
    {
        $lesson = Lesson::findOrFail($idLesson);

        DB::transaction(function () use ($lesson) {
            $this->softDeleteRelatedLessonData($lesson->id);
            $lesson->delete();
        });

        return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " " . __("notification")["removed successfully"] . " (soft delete)");
    }

    public function forceDestroy($idLesson)
    {
        $lesson = Lesson::withTrashed()->findOrFail($idLesson);

        DB::transaction(function () use ($lesson) {
            $this->forceDeleteRelatedLessonData($lesson->id);
            $lesson->forceDelete();
        });

        return redirect()->route('admin.lesson.index')->with('notif', __("lesson") . " berhasil dihapus permanen.");
    }

    private function softDeleteRelatedLessonData($idLesson)
    {
        $materialIds = $this->getLessonMaterialIds($idLesson);

        $this->scopeByLessonOrMaterials(Feedback::query(), $idLesson, $materialIds)->delete();
        $this->scopeByLessonOrMaterials(Grounds::query(), $idLesson, $materialIds)->delete();
        $this->scopeByLessonOrMaterials(Warrants::query(), $idLesson, $materialIds)->delete();
        $this->scopeByLessonOrMaterials(Bacaan::query(), $idLesson, $materialIds)->delete();
        $this->scopeByLessonOrMaterials(Claims::query(), $idLesson, $materialIds)->delete();
        Soal::where('lesson_id', $idLesson)->delete();
        Materials::where('id_lesson', $idLesson)->delete();
    }

    private function restoreRelatedLessonData($idLesson)
    {
        Materials::onlyTrashed()->where('id_lesson', $idLesson)->restore();
        $materialIds = $this->getLessonMaterialIds($idLesson, true);

        $this->scopeByLessonOrMaterials(Feedback::onlyTrashed(), $idLesson, $materialIds)->restore();
        $this->scopeByLessonOrMaterials(Grounds::onlyTrashed(), $idLesson, $materialIds)->restore();
        $this->scopeByLessonOrMaterials(Warrants::onlyTrashed(), $idLesson, $materialIds)->restore();
        $this->scopeByLessonOrMaterials(Bacaan::onlyTrashed(), $idLesson, $materialIds)->restore();
        $this->scopeByLessonOrMaterials(Claims::onlyTrashed(), $idLesson, $materialIds)->restore();
        Soal::onlyTrashed()->where('lesson_id', $idLesson)->restore();
    }

    private function forceDeleteRelatedLessonData($idLesson)
    {
        $materialIds = $this->getLessonMaterialIds($idLesson, true);
        $claimIds = $this->scopeByLessonOrMaterials(Claims::withTrashed(), $idLesson, $materialIds)
            ->pluck('id')
            ->all();
        $soalIds = Soal::withTrashed()->where('lesson_id', $idLesson)->pluck('id')->all();

        $this->deleteRelatedUjianSoalRows($materialIds, $claimIds, $soalIds);

        $this->scopeByLessonOrMaterials(Feedback::withTrashed(), $idLesson, $materialIds)->forceDelete();
        $this->scopeByLessonOrMaterials(Grounds::withTrashed(), $idLesson, $materialIds)->forceDelete();
        $this->scopeByLessonOrMaterials(Warrants::withTrashed(), $idLesson, $materialIds)->forceDelete();
        $this->scopeByLessonOrMaterials(Bacaan::withTrashed(), $idLesson, $materialIds)->forceDelete();
        $this->scopeByLessonOrMaterials(Claims::withTrashed(), $idLesson, $materialIds)->forceDelete();
        Soal::withTrashed()->where('lesson_id', $idLesson)->forceDelete();
        Materials::withTrashed()->where('id_lesson', $idLesson)->forceDelete();
    }

    private function deleteRelatedUjianSoalRows(array $materialIds, array $claimIds, array $soalIds)
    {
        $canDeleteByMaterial = Schema::hasColumn('ujian_soal', 'id_material') && !empty($materialIds);
        $canDeleteByClaim = Schema::hasColumn('ujian_soal', 'claims_id') && !empty($claimIds);
        $canDeleteBySoal = Schema::hasColumn('ujian_soal', 'soal_id') && !empty($soalIds);

        if (!$canDeleteByMaterial && !$canDeleteByClaim && !$canDeleteBySoal) {
            return;
        }

        $ujianSoalQuery = Schema::hasColumn('ujian_soal', 'deleted_at')
            ? UjianSoal::withTrashed()
            : UjianSoal::query();

        $ujianSoalQuery->where(function ($query) use ($canDeleteByMaterial, $materialIds, $canDeleteByClaim, $claimIds, $canDeleteBySoal, $soalIds) {
            if ($canDeleteByMaterial) {
                $query->orWhereIn('id_material', $materialIds);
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

    private function getLessonMaterialIds($idLesson, $includeTrashed = false)
    {
        $query = Materials::query()->where('id_lesson', $idLesson);

        if ($includeTrashed) {
            $query->withTrashed();
        }

        return $query->pluck('id')->all();
    }

    private function scopeByLessonOrMaterials($query, $idLesson, array $materialIds)
    {
        return $query->where(function ($scope) use ($idLesson, $materialIds) {
            $scope->where('id_lesson', $idLesson);

            if (!empty($materialIds)) {
                $scope->orWhereIn('id_material', $materialIds);
            }
        });
    }

}
