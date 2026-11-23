<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use App\Models\Ujian;
use App\Models\UjianSoal;
use App\Models\UjianPeserta;
use App\Models\User;
use App\Models\Log;
use App\Models\Lesson;
use App\Models\Materials;
use App\Models\Claims;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UjianSoalController extends Controller
{

    public function index($id){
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

        $data['dataSoals'] = $getDataSoal;
        $data['menu_aktif'] = "asesor.ujian";

        $ujianPeserta = UjianPeserta::where('ujian_id', $id)->with('user')->get();
        $participantEmails = $ujianPeserta->pluck('user.email')->filter()->unique()->values();
        $materialIds = UjianSoal::where('ujian_id', $id)->pluck('id_material')->filter()->unique()->values();

        $sessionFromLogQuery = Log::query()
            ->whereNotNull('session')
            ->where('session', '!=', '')
            ->whereIn('id_material', $materialIds);

        if ($participantEmails->isNotEmpty()) {
            $sessionFromLogQuery->whereIn('email', $participantEmails);
        }

        $sessionsFromLog = $sessionFromLogQuery
            ->pluck('session')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $sessionsFromPeserta = $ujianPeserta
            ->pluck('session')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $data['sesi'] = $sessionsFromLog->isNotEmpty() ? $sessionsFromLog : $sessionsFromPeserta;
        $data['kelas'] = $ujianPeserta->unique('user_id')->map(function($peserta) {
            return $peserta->user ? $peserta->user->level : null;
        })->filter()->unique()->values();


        return view('page.asesor.ujian.soal', $data);
    }

    public function add($idUjian){
        $data['menu_aktif'] = "asesor.ujian";
        $getData = Ujian::whereId($idUjian)->first();
        $data['data'] = $getData;

        $usedMaterialIds = UjianSoal::where('ujian_id', $idUjian)
        ->pluck('id_material')
        ->toArray();

        $getDataSoal = Materials::whereNotIn('id', $usedMaterialIds)
        ->whereIn('id', function ($query) {
            $query->select('id_material')
                  ->from('claims')
                  ->whereNull('deleted_at');
        })
        ->where('type_challenge', 'reguler')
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

        return view('page.asesor.ujian.soal_add', $data);
    }

    public function log(Request $request, $idUjianSoal, $idLog){
        $kelas = $request->input('kelas');
        $session = $request->input('session');
        $target = $request->input('target');
        $emails = User::where('level', $kelas)->pluck('email')->filter();

        $dataLog = collect();
        $dataLogBack = null;
        $idLatihan = null;

        if (strpos($idLog, 'claim_choice_') === 0) {
            $claimChoice = str_replace('claim_choice_', '', $idLog);
            $claim = Claims::where('id', $claimChoice)
                ->orWhere('id_latihan', $claimChoice)
                ->first();

            if ($claim) {
                $idLatihan = $claim->id_latihan;
                $ujianSoal = UjianSoal::where('ujian_id', $idUjianSoal)
                    ->where('id_material', $claim->id_material)
                    ->get();
            }
        }

        if (strpos($idLog, 'warrant_choice_') === 0) {
            $warrantChoice = str_replace('warrant_choice_', '', $idLog);
            $warrant = Warrants::where('id',$warrantChoice)->first();
            if ($warrant) {
                $idLatihan = $warrant->id_latihan;
                $ujianSoal = UjianSoal::where('ujian_id',$idUjianSoal)->where('id_material',$warrant->id_material)->get();
            }
        } if (strpos($idLog, 'ground_choice_') === 0) {
            $groundChoice = str_replace('ground_choice_', '', $idLog);
            $ground = Grounds::where('id',$groundChoice)->first();
            if ($ground) {
                $idLatihan = $ground->id_latihan;
                $ujianSoal = UjianSoal::where('ujian_id',$idUjianSoal)->where('id_material',$ground->id_material)->get();
            }
        }

        if (isset($idLatihan) && (strpos($idLog, 'warrant_choice_') === 0 || strpos($idLog, 'ground_choice_') === 0 || strpos($idLog, 'claim_choice_') === 0)) {
            $defaultColumn = strpos($idLog, 'claim_choice_') === 0
                ? 'claim'
                : (strpos($idLog, 'warrant_choice_') === 0 ? 'warrant' : 'ground');

            $filterColumn = in_array($target, ['ground', 'warrant', 'claim'], true)
                ? $target
                : $defaultColumn;

            $dataLogQuery = Log::where('id_latihan', $idLatihan)
                ->where($filterColumn, 'LIKE', "%{$idLog}%");

            if ($session) {
                $dataLogQuery->where('session', $session);
            }

            if ($emails->isNotEmpty()) {
                $dataLogQuery->whereIn('email', $emails);
            }

            $dataLog = $dataLogQuery->get();

            $dataLogBack = Log::where('id_latihan', $idLatihan)
                ->where($filterColumn, 'LIKE', "%{$idLog}%")
                ->first();
        }

        $formatDuration = function ($seconds) {
            $seconds = max(0, (int) $seconds);
            $hours = intdiv($seconds, 3600);
            $minutes = intdiv($seconds % 3600, 60);
            $secs = $seconds % 60;
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        };

        $dataLog = $dataLog->groupBy('email')->map(function ($group) use ($formatDuration) {
            $first = $group->first();
            $first->mistake_count = $group->count();
            $first->total_time = $group->sum(function ($item) {
                return (int) ($item->time ?? 0);
            });
            $first->duration_hms = $formatDuration($first->total_time);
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
        $data['menu_aktif'] = "asesor.ujian";
        $data['kelas'] = $kelas;
        $data['session'] = $session;

        return view('page.asesor.ujian.log', $data);
    }

    public function analys(Request $request, $idUjian, $idUjianSoal){
        $data['menu_aktif'] = "asesor.ujian";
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
            ->where('id_lesson', '>', 0)
            ->whereNull('deleted_at')
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $allClaimsByLatihan = Claims::whereIn('id_latihan', $claims->pluck('id_latihan')->filter()->unique()->values())
            ->where('id_lesson', 0)
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('id_latihan');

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
        $claimCount = [];
        $warrantEmailCount = [];
        $groundEmailCount = [];
        $claimEmailCount = [];
        $claimChoiceCount = [];
        $claimChoiceEmailCount = [];

        foreach ($dataLog as $log) {
            if (isset($log->warrant) && $log->warrant !== 'null') {
                $warrantKey = $log->warrant;

                if ($warrantKey !== null) {
                    if (!isset($warrantCount[$warrantKey])) {
                        $warrantCount[$warrantKey] = 0;
                        $warrantEmailCount[$warrantKey] = [];
                    }
                    $warrantCount[$warrantKey]++;
                    $warrantEmailCount[$warrantKey][$log->email] = true;
                }
            }

            if (isset($log->ground) && $log->ground !== 'null') {
                $groundKey = $log->ground;

                if ($groundKey !== null) {
                    if (!isset($groundCount[$groundKey])) {
                        $groundCount[$groundKey] = 0;
                        $groundEmailCount[$groundKey] = [];
                    }
                    $groundCount[$groundKey]++;
                    $groundEmailCount[$groundKey][$log->email] = true;
                }
            }

            if (isset($log->id_latihan)) {
                $claimKey = $log->id_latihan;
                if (!isset($claimCount[$claimKey])) {
                    $claimCount[$claimKey] = 0;
                    $claimEmailCount[$claimKey] = [];
                }
                $claimCount[$claimKey]++;
                $claimEmailCount[$claimKey][$log->email] = true;
            }

            if (isset($log->claim) && $log->claim !== 'null') {
                $claimChoiceKey = $log->claim;

                if ($claimChoiceKey !== null) {
                    if (!isset($claimChoiceCount[$claimChoiceKey])) {
                        $claimChoiceCount[$claimChoiceKey] = 0;
                        $claimChoiceEmailCount[$claimChoiceKey] = [];
                    }
                    $claimChoiceCount[$claimChoiceKey]++;
                    $claimChoiceEmailCount[$claimChoiceKey][$log->email] = true;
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
        $processedGroupedLatihan = [];

        foreach ($feedbackData as $feedbackItem) {
            if (!empty($feedbackItem->ground_feed)) {
                $feedbackMap['ground'][$feedbackItem->id_latihan][] = $feedbackItem->ground_feed;
            }
            if (!empty($feedbackItem->warrant_feed)) {
                $feedbackMap['warrant'][$feedbackItem->id_latihan][] = $feedbackItem->warrant_feed;
            }
        }

        foreach ($claims as $claimData) {
            $groundItems = $groundData->where('id_latihan', $claimData->id_latihan)->values();
            $warrantItems = $warrantData->where('id_latihan', $claimData->id_latihan)->values();
            $maxRows = max($groundItems->count(), $warrantItems->count());
            $formatType = $claimData->format_type ?? Claims::FORMAT_DEFAULT;
            $claimLogCount = $claimCount[$claimData->id_latihan] ?? 0;
            $claimLogEmailCount = count($claimEmailCount[$claimData->id_latihan] ?? []);
            $claimRows = [];

            if (in_array($formatType, [Claims::FORMAT_NORMAL, Claims::FORMAT_IDEAL], true)) {
                if (isset($processedGroupedLatihan[$formatType][$claimData->id_latihan])) {
                    continue;
                }
                $processedGroupedLatihan[$formatType][$claimData->id_latihan] = true;
            }

            if ($formatType === Claims::FORMAT_NORMAL) {
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();
                $normalOptions = $groundItems->map(function ($groundItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount) {
                    $choiceKey = 'ground_choice_' . $groundItem->id;
                    return [
                        'id' => $groundItem->id,
                        'sourceType' => 'ground',
                        'text' => $groundItem->ground,
                        'isKunci' => isset($groundItem->is_correct) && $groundItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                    ];
                })->merge($warrantItems->map(function ($warrantItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount) {
                    $choiceKey = 'warrant_choice_' . $warrantItem->id;
                    return [
                        'id' => $warrantItem->id,
                        'sourceType' => 'warrant',
                        'text' => $warrantItem->warrant,
                        'isKunci' => isset($warrantItem->is_correct) && $warrantItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                    ];
                }))->values()->all();

                $tampungSoal[] = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'format_type' => $formatType,
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                        'normal_options' => $normalOptions,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
                continue;
            }

            if ($formatType === Claims::FORMAT_IDEAL) {
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();
                $idealClaimItems = ($allClaimsByLatihan->get($claimData->id_latihan, collect()))->values();

                $idealOptions = $groundItems->values()->map(function ($groundItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'ground_choice_' . $groundItem->id;
                    return [
                        'id' => $groundItem->id,
                        'sourceType' => 'ground',
                        'label' => $groundItem->ground,
                        'isKunci' => isset($groundItem->is_correct) && $groundItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                })->merge($warrantItems->values()->map(function ($warrantItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'warrant_choice_' . $warrantItem->id;
                    return [
                        'id' => $warrantItem->id,
                        'sourceType' => 'warrant',
                        'label' => $warrantItem->warrant,
                        'isKunci' => isset($warrantItem->is_correct) && $warrantItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                }))->merge($idealClaimItems->map(function ($claimOption, $index) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'claim_choice_' . $claimOption->id;
                    $claimLabel = trim((string)($claimOption->claim ?? '')) !== ''
                        ? $claimOption->claim
                        : ($claimOption->feedback ?? '');
                    return [
                        'id' => $claimOption->id,
                        'sourceType' => 'claim',
                        'label' => $claimLabel,
                        'isKunci' => isset($claimOption->is_correct) && $claimOption->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                }))->values()->all();

                $tampungSoal[] = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'format_type' => $formatType,
                        'ideal_options' => $idealOptions,
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
                continue;
            }

            for ($index = 0; $index < $maxRows; $index++) {
                $groundItem = $groundItems->get($index) ?? null;
                $warrantItem = $warrantItems->get($index) ?? null;

                $groundIsCorrect = isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;
                $isCorrect = ($groundIsCorrect || $warrantIsCorrect) ? 1 : 0;

                $warrants = $warrantItem ? (is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant]) : ['-'];
                $grounds = $groundItem ? (is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground]) : ['-'];
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $soalDetail = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'ground_id' => $groundItem->id ?? null,
                        'warrant_id' => $warrantItem->id ?? null,
                        'ground' => $grounds,
                        'warrant' => $warrants,
                        'feedback' => [
                            'ground' => $feedbackMap['ground'][$claimData->id_latihan] ?? [],
                            'warrant' => $feedbackMap['warrant'][$claimData->id_latihan] ?? [],
                        ],
                        'isKunci' => $isCorrect,
                        'warrantCount' => $warrantCount['warrant_choice_' . ($warrantItem->id ?? '')] ?? 0,
                        'groundCount' => $groundCount['ground_choice_' . ($groundItem->id ?? '')] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount['warrant_choice_' . ($warrantItem->id ?? '')] ?? []),
                        'groundEmailCount' => count($groundEmailCount['ground_choice_' . ($groundItem->id ?? '')] ?? []),
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                        'format_type' => $formatType,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $claimRows[] = $soalDetail;
            }

            if (in_array($formatType, [Claims::FORMAT_NORMAL, Claims::FORMAT_IDEAL], true)) {
                $filteredRows = array_values(array_filter($claimRows, function ($item) {
                    return (($item['opsi']['groundCount'] ?? 0) > 0) || (($item['opsi']['warrantCount'] ?? 0) > 0);
                }));

                if (!empty($filteredRows)) {
                    $claimRows = $filteredRows;
                }
            }

            foreach ($claimRows as $row) {
                $tampungSoal[] = $row;
            }

            $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
        }
        $allPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian)->get();

        $sessionOptionPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian);
        if ($kelas) {
            $sessionOptionPeserta->whereHas('user', function ($query) use ($kelas) {
                $query->where('level', $kelas);
            });
        }

        $sessionOptionEmails = $sessionOptionPeserta->get()->pluck('user.email')->filter()->unique();

        $allSessionsQuery = Log::whereIn('id_latihan', $idLatihanArray)
            ->whereNotNull('session')
            ->where('session', '!=', 0);

        if ($sessionOptionEmails->isNotEmpty()) {
            $allSessionsQuery->whereIn('email', $sessionOptionEmails);
        }

        $allSessions = $allSessionsQuery->pluck('session')->filter()->unique()->sort()->values();
        if ($allSessions->isEmpty()) {
            $allSessions = $allPeserta->pluck('session')->filter()->unique()->sort()->values();
        }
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

        return view('page.asesor.ujian.analys', $data);
    }

    public function analysAjax(Request $request, $idUjian, $idUjianSoal){
        $data['menu_aktif'] = "asesor.ujian";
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
            ->where('id_lesson', '>', 0)
            ->whereNull('deleted_at')
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $allClaimsByLatihan = Claims::whereIn('id_latihan', $claims->pluck('id_latihan')->filter()->unique()->values())
            ->where('id_lesson', 0)
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('id_latihan');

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
        $claimCount = [];
        $warrantEmailCount = [];
        $groundEmailCount = [];
        $claimEmailCount = [];
        $claimChoiceCount = [];
        $claimChoiceEmailCount = [];

        foreach ($dataLog as $log) {
            if (isset($log->warrant) && $log->warrant !== 'null') {
                $warrantKey = $log->warrant;

                if ($warrantKey !== null) {
                    if (!isset($warrantCount[$warrantKey])) {
                        $warrantCount[$warrantKey] = 0;
                        $warrantEmailCount[$warrantKey] = [];
                    }
                    $warrantCount[$warrantKey]++;
                    $warrantEmailCount[$warrantKey][$log->email] = true;
                }
            }

            if (isset($log->ground) && $log->ground !== 'null') {
                $groundKey = $log->ground;

                if ($groundKey !== null) {
                    if (!isset($groundCount[$groundKey])) {
                        $groundCount[$groundKey] = 0;
                        $groundEmailCount[$groundKey] = [];
                    }
                    $groundCount[$groundKey]++;
                    $groundEmailCount[$groundKey][$log->email] = true;
                }
            }

            if (isset($log->id_latihan)) {
                $claimKey = $log->id_latihan;
                if (!isset($claimCount[$claimKey])) {
                    $claimCount[$claimKey] = 0;
                    $claimEmailCount[$claimKey] = [];
                }
                $claimCount[$claimKey]++;
                $claimEmailCount[$claimKey][$log->email] = true;
            }

            if (isset($log->claim) && $log->claim !== 'null') {
                $claimChoiceKey = $log->claim;

                if ($claimChoiceKey !== null) {
                    if (!isset($claimChoiceCount[$claimChoiceKey])) {
                        $claimChoiceCount[$claimChoiceKey] = 0;
                        $claimChoiceEmailCount[$claimChoiceKey] = [];
                    }
                    $claimChoiceCount[$claimChoiceKey]++;
                    $claimChoiceEmailCount[$claimChoiceKey][$log->email] = true;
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
        $processedGroupedLatihan = [];

        foreach ($feedbackData as $feedbackItem) {
            if (!empty($feedbackItem->ground_feed)) {
                $feedbackMap['ground'][$feedbackItem->id_latihan][] = $feedbackItem->ground_feed;
            }
            if (!empty($feedbackItem->warrant_feed)) {
                $feedbackMap['warrant'][$feedbackItem->id_latihan][] = $feedbackItem->warrant_feed;
            }
        }

        foreach ($claims as $claimData) {
            $groundItems = $groundData->where('id_latihan', $claimData->id_latihan)->values();
            $warrantItems = $warrantData->where('id_latihan', $claimData->id_latihan)->values();
            $maxRows = max($groundItems->count(), $warrantItems->count());
            $formatType = $claimData->format_type ?? Claims::FORMAT_DEFAULT;
            $claimLogCount = $claimCount[$claimData->id_latihan] ?? 0;
            $claimLogEmailCount = count($claimEmailCount[$claimData->id_latihan] ?? []);
            $claimRows = [];

            if (in_array($formatType, [Claims::FORMAT_NORMAL, Claims::FORMAT_IDEAL], true)) {
                if (isset($processedGroupedLatihan[$formatType][$claimData->id_latihan])) {
                    continue;
                }
                $processedGroupedLatihan[$formatType][$claimData->id_latihan] = true;
            }

            if ($formatType === Claims::FORMAT_NORMAL) {
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();
                $normalOptions = $groundItems->map(function ($groundItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount) {
                    $choiceKey = 'ground_choice_' . $groundItem->id;
                    return [
                        'id' => $groundItem->id,
                        'sourceType' => 'ground',
                        'text' => $groundItem->ground,
                        'isKunci' => isset($groundItem->is_correct) && $groundItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                    ];
                })->merge($warrantItems->map(function ($warrantItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount) {
                    $choiceKey = 'warrant_choice_' . $warrantItem->id;
                    return [
                        'id' => $warrantItem->id,
                        'sourceType' => 'warrant',
                        'text' => $warrantItem->warrant,
                        'isKunci' => isset($warrantItem->is_correct) && $warrantItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                    ];
                }))->values()->all();

                $tampungSoal[] = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'format_type' => $formatType,
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                        'normal_options' => $normalOptions,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
                continue;
            }

            if ($formatType === Claims::FORMAT_IDEAL) {
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();
                $idealClaimItems = ($allClaimsByLatihan->get($claimData->id_latihan, collect()))->values();

                $idealOptions = $groundItems->values()->map(function ($groundItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'ground_choice_' . $groundItem->id;
                    return [
                        'id' => $groundItem->id,
                        'sourceType' => 'ground',
                        'label' => $groundItem->ground,
                        'isKunci' => isset($groundItem->is_correct) && $groundItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                })->merge($warrantItems->values()->map(function ($warrantItem) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'warrant_choice_' . $warrantItem->id;
                    return [
                        'id' => $warrantItem->id,
                        'sourceType' => 'warrant',
                        'label' => $warrantItem->warrant,
                        'isKunci' => isset($warrantItem->is_correct) && $warrantItem->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                }))->merge($idealClaimItems->map(function ($claimOption, $index) use ($groundCount, $groundEmailCount, $warrantCount, $warrantEmailCount, $claimChoiceCount, $claimChoiceEmailCount) {
                    $choiceKey = 'claim_choice_' . $claimOption->id;
                    $claimLabel = trim((string)($claimOption->claim ?? '')) !== ''
                        ? $claimOption->claim
                        : ($claimOption->feedback ?? '');
                    return [
                        'id' => $claimOption->id,
                        'sourceType' => 'claim',
                        'label' => $claimLabel,
                        'isKunci' => isset($claimOption->is_correct) && $claimOption->is_correct == 1,
                        'groundCount' => $groundCount[$choiceKey] ?? 0,
                        'groundEmailCount' => count($groundEmailCount[$choiceKey] ?? []),
                        'warrantCount' => $warrantCount[$choiceKey] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount[$choiceKey] ?? []),
                        'claimCount' => $claimChoiceCount[$choiceKey] ?? 0,
                        'claimEmailCount' => count($claimChoiceEmailCount[$choiceKey] ?? []),
                    ];
                }))->values()->all();

                $tampungSoal[] = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'format_type' => $formatType,
                        'ideal_options' => $idealOptions,
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
                continue;
            }

            for ($index = 0; $index < $maxRows; $index++) {
                $groundItem = $groundItems->get($index) ?? null;
                $warrantItem = $warrantItems->get($index) ?? null;

                $groundIsCorrect = isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;
                $isCorrect = ($groundIsCorrect || $warrantIsCorrect) ? 1 : 0;

                $warrants = $warrantItem ? (is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant]) : ['-'];
                $grounds = $groundItem ? (is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground]) : ['-'];
                $readingMaterial = $bacaanData->where('id_latihan', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $soalDetail = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'ground_id' => $groundItem->id ?? null,
                        'warrant_id' => $warrantItem->id ?? null,
                        'ground' => $grounds,
                        'warrant' => $warrants,
                        'feedback' => [
                            'ground' => $feedbackMap['ground'][$claimData->id_latihan] ?? [],
                            'warrant' => $feedbackMap['warrant'][$claimData->id_latihan] ?? [],
                        ],
                        'isKunci' => $isCorrect,
                        'warrantCount' => $warrantCount['warrant_choice_' . ($warrantItem->id ?? '')] ?? 0,
                        'groundCount' => $groundCount['ground_choice_' . ($groundItem->id ?? '')] ?? 0,
                        'warrantEmailCount' => count($warrantEmailCount['warrant_choice_' . ($warrantItem->id ?? '')] ?? []),
                        'groundEmailCount' => count($groundEmailCount['ground_choice_' . ($groundItem->id ?? '')] ?? []),
                        'claimCount' => $claimLogCount,
                        'claimEmailCount' => $claimLogEmailCount,
                        'claimLogKey' => $claimData->id_latihan,
                        'format_type' => $formatType,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $claimRows[] = $soalDetail;
            }

            if (in_array($formatType, [Claims::FORMAT_NORMAL, Claims::FORMAT_IDEAL], true)) {
                $filteredRows = array_values(array_filter($claimRows, function ($item) {
                    return (($item['opsi']['groundCount'] ?? 0) > 0) || (($item['opsi']['warrantCount'] ?? 0) > 0);
                }));

                if (!empty($filteredRows)) {
                    $claimRows = $filteredRows;
                }
            }

            foreach ($claimRows as $row) {
                $tampungSoal[] = $row;
            }

            $tampungSoals[] = [$claimData->claim,$claimData->id_latihan];
        }
        $allPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian)->get();

        $sessionOptionPeserta = UjianPeserta::with('user')->where('ujian_id', $idUjian);
        if ($kelas) {
            $sessionOptionPeserta->whereHas('user', function ($query) use ($kelas) {
                $query->where('level', $kelas);
            });
        }

        $sessionOptionEmails = $sessionOptionPeserta->get()->pluck('user.email')->filter()->unique();

        $allSessionsQuery = Log::whereIn('id_latihan', $idLatihanArray)
            ->whereNotNull('session')
            ->where('session', '!=', 0);

        if ($sessionOptionEmails->isNotEmpty()) {
            $allSessionsQuery->whereIn('email', $sessionOptionEmails);
        }

        $allSessions = $allSessionsQuery->pluck('session')->filter()->unique()->sort()->values();
        if ($allSessions->isEmpty()) {
            $allSessions = $allPeserta->pluck('session')->filter()->unique()->sort()->values();
        }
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

        return redirect()->route('asesor.ujian.soal.index', $validatedData['ujian_id']);
    }

    public function remove($idUjian, $idUjianSoal)
    {
        $remove = UjianSoal::where('id_material',$idUjianSoal)->where('ujian_id', $idUjian)->delete();
        return redirect()->route('asesor.ujian.soal.index',$idUjian);
    }
}
