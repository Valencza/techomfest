<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Claims;
use App\Models\Grounds;
use App\Models\Lesson;
use App\Models\Log;
use App\Models\Materials;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianSoal;
use App\Models\User;
use App\Models\Warrants;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BattleExamSoalController extends Controller
{
    public function index($id)
    {
        $getData = Ujian::whereId($id)->first();
        $data['data'] = $getData;

        $getDataSoal = UjianSoal::join('materials', 'ujian_soal.id_material', '=', 'materials.id')
            ->join('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->where('ujian_soal.ujian_id', $id)
            ->whereNull('materials.deleted_at')
            ->select(
                'ujian_soal.*',
                'materials.id as materials_id',
                'materials.name',
                'lesson.name_lesson',
                'lesson.created_at'
            )
            ->get();

        $ujianPeserta = UjianPeserta::where('ujian_id', $id)->with('user')->get();
        $data['sesi'] = $ujianPeserta->pluck('session')->unique();
        $data['kelas'] = $ujianPeserta->unique('user_id')->map(function ($peserta) {
            return $peserta->user ? $peserta->user->level : null;
        })->filter()->unique()->values();

        $data['dataSoals'] = $getDataSoal;
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.soal', $data)->with('battleExam', true);
    }

        public function add($idUjian){
        $data['menu_aktif'] = "asesor.gamification";
        $getData = Ujian::whereId($idUjian)->first();
        $data['data'] = $getData;

        $usedMaterialIds = UjianSoal::where('ujian_id', $idUjian)
        ->pluck('id_material')
        ->toArray();

        $type_challenge = explode('_',$getData->battle_exam);

        $getDataSoal = Materials::whereNotIn('id', $usedMaterialIds)
        ->whereIn('id', function ($query) {
            $query->select('id_material')
                  ->from('claims')
                  ->whereNull('deleted_at');
        })
        ->where('type_challenge', $type_challenge[0] === 'top' ? 'peak_challenge' : 'comeback_challenge')
        ->orderBy('id', 'asc')
        ->get();

        $dataSoalsWithLessons = $getDataSoal->map(function ($material) {
            $lesson = Lesson::select('name_lesson', 'created_at')->find($material->id_lesson);
            $material->lesson_name = $lesson ? $lesson->name_lesson : null;
            $material->lesson_created_at = $lesson ? $lesson->created_at : null;
            return $material;
        });

        $dataSoalsWithLessons = $dataSoalsWithLessons->sortBy('lesson_name');
        $data['dataSoals'] = $dataSoalsWithLessons;

        return view('page.asesor.gamification.battle-exam.soal_add', $data);
    }

    public function log(Request $request, $idUjianSoal, $idLog){
        $kelas = $request->input('kelas');
        $session = $request->input('session');
        $emails = User::where('level', $kelas)->pluck('email')->filter();

        $dataLog = collect();
        if (strpos($idLog, 'warrant_choice_') === 0) {
            $warrantChoice = str_replace('warrant_choice_', '', $idLog);
            $warrant = Warrants::where('id',$warrantChoice)->first();
            $idLatihan = $warrant->id_latihan;
            $ujianSoal = UjianSoal::where('ujian_id',$idUjianSoal)->where('id_material',$warrant->id_material)->get();
        } if (strpos($idLog, 'ground_choice_') === 0) {
            $groundChoice = str_replace('ground_choice_', '', $idLog);
            $ground = Grounds::where('id',$groundChoice)->first();
            $idLatihan = $ground->id_latihan;
            $ujianSoal = UjianSoal::where('ujian_id',$idUjianSoal)->where('id_material',$ground->id_material)->get();
        }

        if (strpos($idLog, 'warrant_choice_') === 0) {
            $warrantChoice = str_replace('warrant_choice_', '', $idLog);
            $dataLogQuery = Log::where('id_latihan', $idLatihan)
                ->where('warrant', 'LIKE', "%warrant_choice_{$warrantChoice}%");

                if ($session) {
                    $dataLogQuery->where('session', $session);
                }

                if ($emails->isNotEmpty()) {
                    $dataLogQuery->whereIn('email', $emails);
                }

            $dataLog = $dataLogQuery->get();


            $dataLogBack = Log::where('id_latihan', $idLatihan)
                ->where('warrant', 'LIKE', "%warrant_choice_{$warrantChoice}%")
                ->first();
        } elseif (strpos($idLog, 'ground_choice_') === 0) {
            $groundChoice = str_replace('ground_choice_', '', $idLog);
            $dataLogQuery = Log::where('id_latihan', $idLatihan)
                ->where('ground', 'LIKE', "%ground_choice_{$groundChoice}%");

            if ($session) {
                $dataLogQuery->where('session', $session);
            }

            if ($emails->isNotEmpty()) {
                $dataLogQuery->whereIn('email', $emails);
            }

            $dataLog = $dataLogQuery->get();

            $dataLogBack = Log::where('id_latihan', $idLatihan)
                ->where('ground', 'LIKE', "%ground_choice_{$groundChoice}%")
                ->first();
        }

        $dataLog = $dataLog->groupBy('email')->map(function ($group) {
            $first = $group->first();
            $first->mistake_count = $group->count();
            return $first;
        })->values();

        if ($dataLogBack !== null) {
            $getData = Ujian::where('id', $idUjianSoal)->first();
            $data['data'] = $getData;
        } else {
            $data['data'] = null;
        }

        $data['dataLog'] = $dataLog;
        $data['dataLogBack'] = $dataLogBack ;
        $data['menu_aktif'] = "asesor.gamification";
        $data['kelas'] = $kelas;
        $data['session'] = $session;

        return view('page.asesor.gamification.battle-exam.log', $data);
    }

    public function analys(Request $request, $idUjian, $idUjianSoal){
        $data['menu_aktif'] = "asesor.gamification";
        $kelas = $request->input('kelas');
        $session = $request->input('session');
        $getData = Ujian::whereId($idUjian)->first();
        $data['data'] = $getData;

        $ujianPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian);

        if ($kelas) {
            $ujianPeserta->whereHas('user', function ($query) use ($kelas) {
                $query->where('level', $kelas);
            });
        }

        if ($session) {
            $ujianPeserta->where('session', $session);
        }

        $filteredPeserta = $ujianPeserta->get();
        $emails = $filteredPeserta->pluck('user.email')->filter()->unique();

        $soalUjian = UjianSoal::where('id_material', $idUjianSoal)
            ->where('ujian_id', $idUjian)
            ->with(['materials'])
            ->get();

        $idMaterials = $soalUjian->pluck('id_material')->toArray();
        $claims = Claims::whereIn('id_material', $idMaterials)
            ->whereNull('deleted_at')
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $idLatihanArray = [];

        foreach ($claims as $item) {
            if (isset($item->id_latihan)) {
                $idLatihanArray[] = $item->id_latihan;
            }
        }

        $dataLog = Log::whereIn('id_latihan', $idLatihanArray);

        if ($session) {
            $dataLog->where('session', $session);
        }

        if ($emails->isNotEmpty()) {
            $dataLog->whereIn('email', $emails);
        }

        $dataLog = $dataLog->get();
        $data['dataLog'] = $dataLog;

        $warrantCount = [];
        $groundCount = [];
        $warrantEmailCount = [];
        $groundEmailCount = [];

        foreach ($dataLog as $log) {
            if (isset($log->warrant)) {
                preg_match('/\d+$/', $log->warrant, $matches);
                $warrantKey = $matches[0] ?? null;

                if ($warrantKey !== null) {
                    if (!isset($warrantCount[$warrantKey])) {
                        $warrantCount[$warrantKey] = 0;
                        $warrantEmailCount[$warrantKey] = [];
                    }
                    $warrantCount[$warrantKey]++;
                    $warrantEmailCount[$warrantKey][$log->email] = true;
                }
            }

            if (isset($log->ground)) {
                preg_match('/\d+$/', $log->ground, $matches);
                $groundKey = $matches[0] ?? null;

                if ($groundKey !== null) {
                    if (!isset($groundCount[$groundKey])) {
                        $groundCount[$groundKey] = 0;
                        $groundEmailCount[$groundKey] = [];
                    }
                    $groundCount[$groundKey]++;
                    $groundEmailCount[$groundKey][$log->email] = true;
                }
            }
        }

        $groundData = DB::table('grounds')
                ->whereIn('id_latihan', $idLatihanArray)
                ->whereNull('deleted_at')
                ->get();

        $warrantData = DB::table('warrants')
                        ->whereIn('id_latihan', $idLatihanArray)
                        ->whereNull('deleted_at')
                        ->get();

        $feedbackData = DB::table('feedback')
                        ->whereIn('id_latihan', $idLatihanArray)
                        ->whereNull('deleted_at')
                        ->get();
        $bacaanData = DB::table('bacaan')->whereIn('id_latihan', $idLatihanArray)->get();

        $tampungSoals = [];
        $tampungSoal = [];
        $feedbackMap = [];

        foreach ($feedbackData as $feedbackItem) {
            if (!empty($feedbackItem->ground_feed)) {
                $feedbackMap['ground'][$feedbackItem->id_latihan][] = $feedbackItem->ground_feed;
            }
            if (!empty($feedbackItem->warrant_feed)) {
                $feedbackMap['warrant'][$feedbackItem->id_latihan][] = $feedbackItem->warrant_feed;
            }
        }

        foreach ($claims as $claimData) {
            $groundItems = $groundData->where('id_latihan', $claimData->id_latihan);
            $warrantItems = $warrantData->where('id_latihan', $claimData->id_latihan);

            foreach ($groundItems as $index => $groundItem) {
                $warrantItem = $warrantItems->get($index) ?? null;

                $groundIsCorrect = isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;
                $isCorrect = ($groundIsCorrect && $warrantIsCorrect) ? 1 : 0;

                $warrants = is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant];
                $grounds = is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground];
                $readingMaterial = $bacaanData->where('id_lesson', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $soalDetail = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'ground_id' => $groundItem->id,
                        'warrant_id' => $warrantItem->id,
                        'ground' => $grounds,
                        'warrant' => $warrants,
                        'feedback' => [
                            'ground' => $feedbackMap['ground'][$claimData->id_latihan] ?? [],
                            'warrant' => $feedbackMap['warrant'][$claimData->id_latihan] ?? [],
                        ],
                        'isKunci' => $isCorrect,
                        'warrantCount' => $warrantCount[$warrantItem->id] ?? 0,
                        'groundCount' => $groundCount[$groundItem->id] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$warrantItem->id] ?? []),
                        'groundEmailCount' => count($groundEmailCount[$groundItem->id] ?? []),
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoal[] = $soalDetail;
            }
            $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
        }
        $allPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian)->get();

        $allSessions = $allPeserta->pluck('session')->unique()->values();
        $allClasses = $allPeserta->unique('user_id')->map(function ($peserta) {
            return $peserta->user ? $peserta->user->level : null;
        })->filter()->unique()->values();

        $data['kelass'] = $allClasses;
        $data['sesis'] = $allSessions;
        $data['kelas'] = $kelas;
        $data['sesi'] = $session;

        $bacaan = $bacaanData->pluck('soal_bacaan')->toArray();
        $currentQuestion = 0;

        $data['dataSoals'] = $tampungSoal;
        $data['readingSoal'] = !empty($tampungSoals) ? $tampungSoals : null;
        $data['bacaanSoal'] = !empty($bacaan) ? $bacaan : null;
        $data['noSoal'] = $idUjianSoal;
        $data['ujianSoal'] = $soalUjian;
        $data['currentQuestion'] = $currentQuestion;

        return view('page.asesor.gamification.battle-exam.analys', $data);
    }

    public function analysAjax(Request $request, $idUjian, $idUjianSoal){
        $data['menu_aktif'] = "asesor.gamification";
        $kelas = $request->input('kelas');
        $session = $request->input('session');
        $getData = Ujian::whereId($idUjian)->first();
        $data['data'] = $getData;

        $ujianPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian);

        if ($kelas) {
            $ujianPeserta->whereHas('user', function ($query) use ($kelas) {
                $query->where('level', $kelas);
            });
        }

        if ($session) {
            $ujianPeserta->where('session', $session);
        }

        $filteredPeserta = $ujianPeserta->get();
        $emails = $filteredPeserta->pluck('user.email')->filter()->unique();

        $soalUjian = UjianSoal::where('id_material', $idUjianSoal)
            ->where('ujian_id', $idUjian)
            ->with(['materials'])
            ->get();

        $idMaterials = $soalUjian->pluck('id_material')->toArray();
        $claims = Claims::whereIn('id_material', $idMaterials)
            ->whereNull('deleted_at')
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $idLatihanArray = [];

        foreach ($claims as $item) {
            if (isset($item->id_latihan)) {
                $idLatihanArray[] = $item->id_latihan;
            }
        }

        $dataLog = Log::whereIn('id_latihan', $idLatihanArray);

        if ($session) {
            $dataLog->where('session', $session);
        }

        if ($emails->isNotEmpty()) {
            $dataLog->whereIn('email', $emails);
        }

        $dataLog = $dataLog->get();
        $data['dataLog'] = $dataLog;

        $warrantCount = [];
        $groundCount = [];
        $warrantEmailCount = [];
        $groundEmailCount = [];

        foreach ($dataLog as $log) {
            if (isset($log->warrant)) {
                preg_match('/\d+$/', $log->warrant, $matches);
                $warrantKey = $matches[0] ?? null;

                if ($warrantKey !== null) {
                    if (!isset($warrantCount[$warrantKey])) {
                        $warrantCount[$warrantKey] = 0;
                        $warrantEmailCount[$warrantKey] = [];
                    }
                    $warrantCount[$warrantKey]++;
                    $warrantEmailCount[$warrantKey][$log->email] = true;
                }
            }

            if (isset($log->ground)) {
                preg_match('/\d+$/', $log->ground, $matches);
                $groundKey = $matches[0] ?? null;

                if ($groundKey !== null) {
                    if (!isset($groundCount[$groundKey])) {
                        $groundCount[$groundKey] = 0;
                        $groundEmailCount[$groundKey] = [];
                    }
                    $groundCount[$groundKey]++;
                    $groundEmailCount[$groundKey][$log->email] = true;
                }
            }
        }

        $groundData = DB::table('grounds')
                ->whereIn('id_latihan', $idLatihanArray)
                ->whereNull('deleted_at')
                ->get();

        $warrantData = DB::table('warrants')
                        ->whereIn('id_latihan', $idLatihanArray)
                        ->whereNull('deleted_at')
                        ->get();

        $feedbackData = DB::table('feedback')
                        ->whereIn('id_latihan', $idLatihanArray)
                        ->whereNull('deleted_at')
                        ->get();
        $bacaanData = DB::table('bacaan')->whereIn('id_latihan', $idLatihanArray)->get();

        $tampungSoals = [];
        $tampungSoal = [];
        $feedbackMap = [];

        foreach ($feedbackData as $feedbackItem) {
            if (!empty($feedbackItem->ground_feed)) {
                $feedbackMap['ground'][$feedbackItem->id_latihan][] = $feedbackItem->ground_feed;
            }
            if (!empty($feedbackItem->warrant_feed)) {
                $feedbackMap['warrant'][$feedbackItem->id_latihan][] = $feedbackItem->warrant_feed;
            }
        }

        foreach ($claims as $claimData) {
            $groundItems = $groundData->where('id_latihan', $claimData->id_latihan);
            $warrantItems = $warrantData->where('id_latihan', $claimData->id_latihan);

            foreach ($groundItems as $index => $groundItem) {
                $warrantItem = $warrantItems->get($index) ?? null;

                $groundIsCorrect = isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;
                $isCorrect = ($groundIsCorrect && $warrantIsCorrect) ? 1 : 0;

                $warrants = is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant];
                $grounds = is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground];
                $readingMaterial = $bacaanData->where('id_lesson', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $soalDetail = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'ground_id' => $groundItem->id,
                        'warrant_id' => $warrantItem->id,
                        'ground' => $grounds,
                        'warrant' => $warrants,
                        'feedback' => [
                            'ground' => $feedbackMap['ground'][$claimData->id_latihan] ?? [],
                            'warrant' => $feedbackMap['warrant'][$claimData->id_latihan] ?? [],
                        ],
                        'isKunci' => $isCorrect,
                        'warrantCount' => $warrantCount[$warrantItem->id] ?? 0,
                        'groundCount' => $groundCount[$groundItem->id] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$warrantItem->id] ?? []),
                        'groundEmailCount' => count($groundEmailCount[$groundItem->id] ?? []),
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoal[] = $soalDetail;
            }
            $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
        }
        $allPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian)->get();

        $allSessions = $allPeserta->pluck('session')->unique();
        $allClasses = $allPeserta->unique('user_id')->map(function ($peserta) {
            return $peserta->user ? $peserta->user->level : null;
        })->filter()->unique()->values();

        $data['kelass'] = $allClasses;
        $data['sesis'] = $allSessions;
        $data['kelas'] = $kelas;
        $data['sesi'] = $session;

        $bacaan = $bacaanData->pluck('soal_bacaan')->toArray();
        $currentQuestion = 0;

        $data['dataSoals'] = $tampungSoal;
        $data['readingSoal'] = !empty($tampungSoals) ? $tampungSoals : null;
        $data['bacaanSoal'] = !empty($bacaan) ? $bacaan : null;
        $data['noSoal'] = $idUjianSoal;
        $data['ujianSoal'] = $soalUjian;
        $data['currentQuestion'] = $currentQuestion;

        return response()->json([
            'dataSoals' => $tampungSoal,
            'bacaanSoal' => $bacaan,
            'kelas' => $kelas,
            'sesi' => $session,
            'data' => $data,
            'noSoal' => $idUjianSoal,
            'ujianSoal' => $soalUjian,
            'currentQuestion' => $currentQuestion
        ]);
    }

    public function save()
    {
        $validatedData = request()->validate([
            'ujian_id' => 'required',
        ]);

        foreach (request('materials') as $peserta) {
            $pdata = [
                'ujian_id' => $validatedData['ujian_id'],
                'id_material'=>$peserta,
                'created_at'=>Carbon::now()
            ];

            UjianSoal::insert($pdata);
        }

        return redirect()->route('asesor.gamification.battle-exam.soal.index', $validatedData['ujian_id']);
    }

    public function remove($idUjian, $idUjianSoal)
    {
        $remove = UjianSoal::where('id_material',$idUjianSoal)->where('ujian_id', $idUjian)->delete();
        return redirect()->route('asesor.gamification.battle-exam.soal.index',$idUjian);
    }
}
