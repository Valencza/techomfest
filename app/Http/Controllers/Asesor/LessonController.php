<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Claims;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Feedback;
use App\Models\Soal;
use App\Models\Materials;
use App\Models\Bacaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Lesson::orderBy('id', 'asc')
        ->select(
            'lesson.*',
        );

        if (!empty($cari)) {
            $getData->where('name_lesson', 'like', '%'.$cari.'%');
        }

        $getData = $getData->paginate(10);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.lesson";

        return view('page.asesor.lesson.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "asesor.lesson";

        return view('page.asesor.lesson.add', $data);
    }

    public function edit($idLesson)
    {
        $getData = Lesson::whereId($idLesson)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "asesor.lesson";

        return view('page.asesor.lesson.edit', $data);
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

        return redirect()->route('asesor.lesson.index')->with('notif', __("lesson") . " " . __("notification")["saved successfully"]);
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

        return redirect()->route('asesor.lesson.index')->with('notif', __("lesson") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idLesson)
    {
        $lesson = Lesson::findOrFail($idLesson);

        DB::transaction(function () use ($lesson, $idLesson) {
            $materialIds = Materials::where('id_lesson', $idLesson)->pluck('id')->all();

            $this->scopeByLessonOrMaterials(Feedback::query(), $idLesson, $materialIds)->delete();
            $this->scopeByLessonOrMaterials(Grounds::query(), $idLesson, $materialIds)->delete();
            $this->scopeByLessonOrMaterials(Warrants::query(), $idLesson, $materialIds)->delete();
            $this->scopeByLessonOrMaterials(Bacaan::query(), $idLesson, $materialIds)->delete();
            $this->scopeByLessonOrMaterials(Claims::query(), $idLesson, $materialIds)->delete();
            Soal::where('lesson_id', $idLesson)->delete();
            Materials::where('id_lesson', $idLesson)->delete();
            $lesson->delete();
        });

        return redirect()->route('asesor.lesson.index')->with('notif', __("lesson") . " " . __("notification")["removed successfully"]);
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
