<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Peserta;
use App\Models\PracticeLog;
use App\Models\Ujian;
use App\Models\UjianSoal;
use App\Models\UjianPeserta;
use App\Models\UjianPesertaJawaban;
use App\Models\Claims;
use App\Models\LogExpression;
use App\Models\LogExpressionReading;
use App\Models\Profile;
use App\Models\Task;
use App\Models\User;
use App\Models\UserTask;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class UjianPesertaController extends Controller
{

    public function index($id)
    {
        $getData = Ujian::whereId($id)->first();
        $data['data'] = $getData;

        $typeMapping = [
            0 => 'viat_map',
            1 => 'scratch',
            2 => 'scratch1',
            3 => 'battle_exam',
            4 => 'scratch3',
        ];

        $type_ujian = $typeMapping[$getData->type_latihan] ?? '';

        $getDataPeserta = UjianPeserta::where('ujian_peserta.ujian_id', $id)
            ->where('type_ujian', $type_ujian)
            ->join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->select(
                'ujian_peserta.*',
                'users.nama AS nama_peserta',
                'users.level AS level',
                'ujian_peserta.type_ujian',
                'ujian_peserta.status',
                'ujian_peserta.last_activity'
            )
            ->get();

        $data['dataPesertas'] = $getDataPeserta->groupBy('level');
        $data['menu_aktif'] = "asesor.ujian";

        return view('page.asesor.ujian.peserta', $data);
    }

    public function add($idUjian)
    {
        $data['menu_aktif'] = "asesor.ujian";
        $getData = Ujian::whereId($idUjian)->first();
        $data['data'] = $getData;

        $typeMapping = [
            0 => 'viat_map',
            1 => 'scratch',
            2 => 'scratch1',
            3 => 'battle_exam',
            4 => 'scratch3',
        ];

        $typeUjian = $typeMapping[$getData->type_latihan] ?? '';

        $idUjians = DB::table('ujian')->pluck('id');

        $pesertaHasAllUjian = DB::table('users')
            ->leftJoin('ujian_peserta', 'users.id', '=', 'ujian_peserta.user_id')
            ->whereNotIn('users.level', ['1', '2'])
            ->whereNotIn('ujian_peserta.ujian_id', $idUjians)
            ->groupBy('users.id')
            ->pluck('users.id');

        $pesertaInThisUjian = DB::table('users')
            ->leftJoin('ujian_peserta', 'users.id', '=', 'ujian_peserta.user_id')
            ->whereNotIn('users.level', ['1', '2'])
            ->where('ujian_peserta.ujian_id', [$getData->id])
            ->where('ujian_peserta.type_ujian', [$typeUjian])
            ->pluck('users.id');

        if ($getData->type_latihan !== 3) {
            $pesertaHasAllUjian = DB::table('users')
                ->leftJoin('ujian_peserta', 'users.id', '=', 'ujian_peserta.user_id')
                ->whereNotIn('users.level', ['1', '2'])
                ->whereNotIn('ujian_peserta.ujian_id', $idUjians)
                ->groupBy('users.id')
                ->pluck('users.id');

            $getDataPeserta = DB::table('users')
                ->leftJoin('ujian_peserta', 'users.id', '=', 'ujian_peserta.user_id')
                // ->whereNull('ujian_peserta.user_id')
                ->whereNotIn('users.level', ['1', '2'])
                ->whereNotIn('users.id', $pesertaHasAllUjian)
                ->whereNotIn('users.id', $pesertaInThisUjian)
                ->orderByRaw('ujian_peserta.user_id IS NOT NULL')
                ->orderBy('users.level', 'asc')
                ->orderBy('users.nama', 'asc')
                ->groupBy('users.id')
                ->select('users.*')
                ->get();

            $getDataPeserta = $getDataPeserta->groupBy('level');
        } else {
            $pesertaUjian = UjianPeserta::where('ujian_id', $getData->id)
                ->where('type_ujian', 'battle_exam')
                ->exists();
            if ($pesertaUjian) {
                $getDataPeserta = collect([]);
            } else {
                $getDataPeserta = User::select(
                    'users.*',
                    'avatars.avatar_picture',
                    DB::raw('COALESCE(profiles.current_xp, 0) AS current_xp'),
                    DB::raw('COALESCE(COUNT(DISTINCT log.id), 0) AS totalStep'),
                    DB::raw('COALESCE(SUM(log.time), 0) AS timeTotal'),
                    DB::raw('COALESCE(COUNT(DISTINCT CASE WHEN practice_logs.selesai_dikerjakan IS NOT NULL THEN practice_logs.id END), 0) AS practiceTotal'),
                )
                    ->leftJoin('profiles', 'profiles.user_id', 'users.id')
                    ->leftJoin('avatars', 'avatars.id', 'profiles.avatar_id')
                    ->leftJoin('log', 'log.email', 'users.email')
                    ->leftJoin('ujian_peserta', 'ujian_peserta.user_id', 'users.id')
                    ->leftJoin('practice_logs', 'practice_logs.id_ujian_peserta', 'ujian_peserta.id')
                    ->where('users.level', '!=', '1')
                    ->where('users.level', '!=', '2')
                    ->groupBy('users.id', 'current_xp', 'avatars.avatar_picture')
                    ->orderBy('current_xp', 'desc')
                    ->orderBy('totalStep', 'asc')
                    ->orderBy('timeTotal', 'asc')
                    ->orderBy('practiceTotal', 'asc')
                    ->get();

                $getDataPeserta = $getDataPeserta
                    ->groupBy('level')
                    ->map(function ($group) use ($pesertaInThisUjian) {
                        return $group
                            ->take(5)
                            ->whereNotIn('id', $pesertaInThisUjian);
                    });
            }
        }

        $data['dataPesertas'] = $getDataPeserta;

        return view('page.asesor.ujian.peserta_add', $data);
    }

    public function save()
    {
        $validatedData = request()->validate([
            'ujian_id' => 'required',
        ]);

        $type_ujian = Ujian::where('id', $validatedData['ujian_id'])->first();

        if ($type_ujian->type_latihan == 0) {
            foreach (request('pesertas') as $peserta) {

                $tipeUjianData = [
                    'viat_map' => [
                        'ujian_id' => $validatedData['ujian_id'],
                        'user_id' => $peserta,
                        'type_ujian' => 'viat_map',
                    ],
                ];

                foreach ($tipeUjianData as $key => $value) {
                    UjianPeserta::create($value);
                }

                if ($type_ujian->gamification === 1) {
                    $profile = Profile::where('user_id', $peserta)->first();

                    if (!$profile) {
                        $profile = Profile::create([
                            'user_id' => $peserta,
                            'level_id' => 1,
                            'avatar_id' => 1
                        ]);
                    }
                }
            }
        } elseif ($type_ujian->type_latihan == 1) {
            foreach (request('pesertas') as $peserta) {

                $tipeUjianData = [
                    'scratch1' => [
                        'ujian_id' => $validatedData['ujian_id'],
                        'user_id' => $peserta,
                        'type_ujian' => 'scratch',
                    ]
                ];

                foreach ($tipeUjianData as $key => $value) {
                    UjianPeserta::create($value);
                }
            }
        } elseif ($type_ujian->type_latihan == 2) {
            foreach (request('pesertas') as $peserta) {

                $tipeUjianData = [
                    'scratch1' => [
                        'ujian_id' => $validatedData['ujian_id'],
                        'user_id' => $peserta,
                        'type_ujian' => 'scratch1',
                    ]
                ];

                foreach ($tipeUjianData as $key => $value) {
                    UjianPeserta::create($value);
                }
            }
        } elseif ($type_ujian->type_latihan == 3) {
            foreach (request('pesertas') as $peserta) {

                $tipeUjianData = [
                    'battle_exam' => [
                        'ujian_id' => $validatedData['ujian_id'],
                        'user_id' => $peserta,
                        'type_ujian' => 'battle_exam',
                        'battle_created' => Carbon::now(),
                    ]
                ];

                foreach ($tipeUjianData as $key => $value) {
                    UjianPeserta::create($value);
                }
            }
        } elseif ($type_ujian->type_latihan == 4) {
            foreach (request('pesertas') as $peserta) {
                UjianPeserta::create([
                    'ujian_id' => $validatedData['ujian_id'],
                    'user_id' => $peserta,
                    'type_ujian' => 'scratch3',
                ]);
            }
        }

        return redirect()->route('asesor.ujian.peserta.index', $validatedData['ujian_id']);
    }

    public function remove($idUjian, $idUjianPeserta)
    {
        // Hapus practice_logs dulu untuk menghindari foreign key constraint
        PracticeLog::where('id_ujian_peserta', $idUjianPeserta)->delete();

        $remove = UjianPeserta::whereId($idUjianPeserta)->delete();
        return redirect()->route('asesor.ujian.peserta.index', $idUjian);
    }

    public function nilai($idUjian, $idUjianPeserta)
    {
        $pesertaid = UjianPeserta::whereId($idUjianPeserta)->first();
        $materialIds = UjianSoal::where('ujian_id', $idUjian)->pluck('id_material');
        $claimsData = Claims::whereIn('id_material', $materialIds)->whereNull('deleted_at')->get();
        $idLatihanList = $claimsData->pluck('id_latihan')->toArray();

        $getJawaban = UjianPesertaJawaban::where('ujian_peserta_jawaban.id_ujian_peserta', $idUjianPeserta)
            ->join('materials', 'ujian_peserta_jawaban.id_material', '=', 'materials.id')
            ->join('claims', 'ujian_peserta_jawaban.claims_id', '=', 'claims.id')
            ->select(
                'ujian_peserta_jawaban.id AS idJawaban',
                'claims.id AS idSoal',
                'claims.claim',
                'ujian_peserta_jawaban.id_soal_opsi_jawaban AS jawaban_peserta',
                'ujian_peserta_jawaban.toulmin AS jenis',
                'ujian_peserta_jawaban.nilai AS nilai'
            )
            ->get();

        $soalUjian = UjianSoal::where('ujian_id', $idUjian)
            ->get()
            ->map(function ($ujianSoal) {
                $detailSoal = Claims::where('id_material', $ujianSoal->id_material)
                    ->whereNull('deleted_at')
                    ->get();

                $ujianSoal->soal = $detailSoal;
                return $ujianSoal;
            });

        $tampungSoal = [];
        if (!empty($soalUjian)) {
            foreach ($soalUjian as $soalUjianItem) {
                $soalUjianArray = $soalUjianItem->toArray();
                foreach ($soalUjianItem->soal as $soal) {
                    $tampungSoal[] = $soal;
                }
            }
        }

        $tampungJawaban = [];
        if (!empty($getJawaban)) {
            foreach ($getJawaban as $jawaban) {
                $jawaban = $jawaban->toArray();

                $idSoal = $jawaban['idSoal'];
                $idJawaban = $jawaban['idJawaban'];
                $jawabanPeserta = $jawaban['jawaban_peserta'];
                $tampungJawaban[] = $jawaban;
            }
        }

        $data['soals'] = $tampungSoal;
        $data['jawaban'] = $getJawaban;
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idUjian'] = $idUjian;

        return view('page.asesor.ujian.nilai', $data);
    }

    public function nilaiScratch2($idUjian, $idUjianPeserta)
    {
        $pesertaid = UjianPeserta::whereId($idUjianPeserta)->first();
        $getJawaban = UjianPesertaJawaban::where('ujian_peserta_jawaban.id_ujian_peserta', $idUjianPeserta)
            ->select(
                'ujian_peserta_jawaban.id AS idJawaban',
                'ujian_peserta_jawaban.claims_id AS idClaims',
                'ujian_peserta_jawaban.id_soal_opsi_jawaban AS jawaban_peserta',
                'ujian_peserta_jawaban.toulmin AS jenis',
                'ujian_peserta_jawaban.nilai AS nilai'
            )
            ->get();

        $tampungJawaban = [];
        if (!$getJawaban->isEmpty()) {
            foreach ($getJawaban as $jawaban) {
                $jawabanArray = $jawaban->toArray();
                $claimsId = $jawabanArray['idClaims'];

                if (!isset($tampungJawaban[$claimsId])) {
                    $tampungJawaban[$claimsId] = [
                        'idClaims' => $jawabanArray['idClaims'],
                        'jawaban_peserta' => [],
                        'jenis' => $jawabanArray['jenis'],
                        'total_nilai' => 0
                    ];
                }

                $tampungJawaban[$claimsId]['jawaban_peserta'][] = [
                    'idJawaban' => $jawabanArray['idJawaban'],
                    'jawaban_peserta' => $jawabanArray['jawaban_peserta'],
                    'jenis' => $jawabanArray['jenis'],
                    'nilai' => $jawabanArray['nilai']
                ];

                $tampungJawaban[$claimsId]['total_nilai'] += $jawabanArray['nilai'];
            }
        }

        $data['jawaban'] = array_values($tampungJawaban);
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idUjian'] = $idUjian;
        return view('page.asesor.ujian.nilai_scratch', $data);
    }

    public function nilaiSummary($idUjian, $idUjianPeserta)
    {
        $getJawaban = UjianPesertaJawaban::where('id_ujian_peserta', $idUjianPeserta)
            ->select(
                'id as idJawaban',
                'claims_id as idClaims',
                'id_soal_opsi_jawaban as jawaban_peserta',
                'toulmin as jenis',
                'session',
                'nilai'
            )
            ->orderBy('session', 'asc')
            ->get();

        $tampungJawaban = [];

        foreach ($getJawaban as $jawaban) {
            $session = $jawaban->session;

            if (!isset($tampungJawaban[$session])) {
                $tampungJawaban[$session] = [];
            }

            $tampungJawaban[$session][] = [
                'jawaban_peserta' => $jawaban->jawaban_peserta,
                'nilai' => $jawaban->nilai
            ];
        }

        $data['jawaban'] = [];

        foreach ($tampungJawaban as $session => $items) {

            $nilai = null;

            foreach ($items as $item) {
                if ($item['nilai'] !== null) {
                    $nilai = $item['nilai'];
                    break;
                }
            }

            $data['jawaban'][] = [
                'session' => $session,
                'nilai' => $nilai,
                'data' => $items
            ];
        }

        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idUjian'] = $idUjian;

        return view('page.asesor.ujian.nilai_summary', $data);
    }

    public function saveNilai()
    {
        $validatedData = request()->validate([
            'idSoal' => 'required',
            'idUjianPeserta' => 'required',
            'nilai' => 'numeric|min:0|max:100'
        ]);

        $idUjianPeserta = $validatedData['idUjianPeserta'];
        $idSoal = $validatedData['idSoal'];
        $nilai = $validatedData['nilai'];

        $getNilai = UjianPesertaJawaban::where('id_ujian_peserta', $idUjianPeserta)
            ->where('claims_id', $idSoal)
            ->first();

        if ($getNilai) {

            $getNilai->nilai = $nilai;
            $getNilai->save();

            return response()->json(['success' => true, 'data' => $getNilai]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }

    public function saveNilaiSummary()
    {
        $validatedData = request()->validate([
            'idUjianPeserta' => 'required',
            'session' => 'required',
            'nilai' => 'nullable|numeric|min:0|max:100'
        ]);

        $idUjianPeserta = $validatedData['idUjianPeserta'];
        $session = $validatedData['session'];
        $nilai = $validatedData['nilai'];

        $getData = UjianPesertaJawaban::where('id_ujian_peserta', $idUjianPeserta)
            ->where('session', $session)
            ->first();

        if ($getData) {
            $getData->nilai = $nilai;
            $getData->save();
            return response()->json([
                'success' => true,
                'data' => $getData
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data not found'
        ]);
    }

    public function logchat($idUjian, $idUjianPeserta, $sesi = null)
    {
        $sesi = isset($sesi) ? (string) $sesi : null;
        $idPeserta = UjianPeserta::whereId($idUjianPeserta)->first();
        $namaPeserta = $idPeserta->user_id;
        $getDataUser = User::whereId($namaPeserta)->first();
        $getJawaban = UjianPesertaJawaban::where('ujian_peserta_jawaban.id_ujian_peserta', $idUjianPeserta)
            ->select(
                'ujian_peserta_jawaban.id AS idJawaban',
                'ujian_peserta_jawaban.claims_id AS idClaims',
                'ujian_peserta_jawaban.id_soal_opsi_jawaban AS jawaban_peserta',
                'ujian_peserta_jawaban.toulmin AS jenis',
                'ujian_peserta_jawaban.nilai AS nilai'
            )
            ->get();
        $tampungJawaban = [];
        if (!$getJawaban->isEmpty()) {
            foreach ($getJawaban as $jawaban) {
                $jawabanArray = $jawaban->toArray();
                $claimsId = $jawabanArray['idClaims'];

                if (!isset($tampungJawaban[$claimsId])) {
                    $tampungJawaban[$claimsId] = [
                        'idClaims' => $jawabanArray['idClaims'],
                        'idLatihan' => null,
                        'jawaban_peserta' => [],
                        'jenis' => $jawabanArray['jenis'],
                        'total_nilai' => 0
                    ];
                    $claim = Claims::find($claimsId);
                    if ($claim) {
                        $tampungJawaban[$claimsId]['idLatihan'] = $claim->id_latihan;
                        $tampungJawaban[$claimsId]['jawaban_peserta'][] = [
                            'idJawaban' => $claim->id,
                            'jawaban_peserta' => $claim->claim,
                            'jenis' => 'claim',
                            'nilai' => 0
                        ];
                    }
                }

                $tampungJawaban[$claimsId]['jawaban_peserta'][] = [
                    'idJawaban' => $jawabanArray['idJawaban'],
                    'jawaban_peserta' => $jawabanArray['jawaban_peserta'],
                    'jenis' => $jawabanArray['jenis'],
                    'nilai' => $jawabanArray['nilai']
                ];

                $tampungJawaban[$claimsId]['total_nilai'] += $jawabanArray['nilai'];
            }
        }
        // dd($sesi);
        // $sesi = null;
        if ($sesi != null) {
            $chat = Chat::where('id_ujian_peserta', $idUjianPeserta)->where('user_id', $idPeserta->user_id)->where('session', $sesi)->select('id', 'id_lesson', 'id_material', 'id_latihan', 'id_ujian', 'id_ujian_peserta', 'user_id', 'message', 'response')->get();
        } else {
            $chat = Chat::where('id_ujian_peserta', $idUjianPeserta)->where('user_id', $idPeserta->user_id)->select('id', 'id_lesson', 'id_material', 'id_latihan', 'id_ujian', 'id_ujian_peserta', 'user_id', 'message', 'response')->get();
        }
        $sesiChat = Chat::where('id_ujian_peserta', $idUjianPeserta)->where('user_id', $idPeserta->user_id)->select('session')->distinct()->get();
        $sesiChat = $sesiChat->pluck('session')->toArray();
        $data['sesiChat'] = $sesiChat;

        $data['jawaban'] = array_values($tampungJawaban);
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idUjian'] = $idUjian;

        $data['chat'] = $chat;
        $data['namaPeserta'] = $getDataUser->nama;
        $data['kelas'] = $getDataUser->level;
        //    dd($data);
        return view('page.asesor.ujian.logchat', $data);
    }

    private function expandPerSecond($expressions)
    {
        $result = [];

        $grouped = $expressions->groupBy('session');

        foreach ($grouped as $session => $items) {

            $items = $items->sortBy('created_at')->values();

            foreach ($items as $i => $current) {
                $next = $items[$i + 1] ?? null;

                $start = \Carbon\Carbon::parse($current->created_at);
                $end   = $next
                    ? \Carbon\Carbon::parse($next->created_at)
                    : $start->copy()->addSecond();

                $currentTime = (int) $current->time;

                for ($t = $start->copy(); $t < $end; $t->addSecond()) {

                    $result[] = (object)[
                        'timestamp' => $t->copy(),
                        'time' => $currentTime,
                        'expression' => $current->expression,
                        'confidence' => $current->confidence,
                        'argumen' => $current->argumen,
                        'attempt' => $current->attempt,
                        'session' => $session,
                    ];

                    $currentTime++;
                }
            }
        }

        return collect($result)
            ->sortBy([
                ['session', 'asc'],
                ['timestamp', 'asc']
            ])
            ->values();
    }

    private function getFilteredExpressions($idUjian, $idUjianPeserta)
    {
        $type = request('type', 'test');

        $model = match ($type) {
            'reading' => LogExpressionReading::class,
            'test'    => LogExpression::class,
            default   => LogExpression::class,
        };

        $query = $model::where('ujian_id', $idUjian)
            ->where('ujian_peserta_id', $idUjianPeserta);

        if (request('session')) {
            $query->where('session', request('session'));
        }

        $map = [
            'pre'       => '1',
            // 'learning'  => '2',
            'post'      => '2',
        ];

        if ($type === 'reading') {
            if (request('attempt') && isset($map[request('attempt')])) {
                $query->where('attempt', $map[request('attempt')]);
            }
        }

        return $query->orderBy('time', 'asc')->get();
    }

    private function prepareExpressions($idUjian, $idUjianPeserta)
    {
        return $this->getFilteredExpressions($idUjian, $idUjianPeserta)
            ->sortBy([
                ['session', 'asc'],
                ['time', 'asc']
            ])
            ->values();
    }

    private function calculateEmotionDuration($expressions)
    {
        $grouped = $expressions->groupBy('session');

        $durationCounts = [];

        foreach ($grouped as $items) {
            $sorted = $items->values();

            foreach ($sorted as $i => $current) {
                $next = $sorted[$i + 1] ?? null;

                $start = $current->time;
                $end   = $next ? $next->time : $start + 1;

                $durationCounts[$current->expression] =
                    ($durationCounts[$current->expression] ?? 0) + ($end - $start);
            }
        }

        return $durationCounts;
    }

    public function logExpression($idUjian, $idUjianPeserta)
    {
        $data      = Ujian::findOrFail($idUjian);
        $idPeserta = UjianPeserta::findOrFail($idUjianPeserta);
        $peserta   = User::findOrFail($idPeserta->user_id);

        $expressions = $this->prepareExpressions($idUjian, $idUjianPeserta);

        $type = request('type', 'test');

        $model = match ($type) {
            'reading' => LogExpressionReading::class,
            'test'    => LogExpression::class,
            default   => LogExpression::class,
        };

        $sessions = $model::where('ujian_id', $idUjian)
            ->where('ujian_peserta_id', $idUjianPeserta)
            ->distinct()
            ->pluck('session');

        $durationCounts = $this->calculateEmotionDuration($expressions);

        $emotionLabels = ['disgust', 'fear', 'happy', 'neutral', 'angry', 'sad', 'surprise'];
        $emotionValues = array_map(fn($e) => $durationCounts[$e] ?? 0, $emotionLabels);

        return view('page.asesor.ujian.log_expression', [
            'data'             => $data,
            'peserta'          => $peserta,
            'idPeserta'        => $idPeserta,
            'sessions'         => $sessions,
            'emotionCounts'    => $durationCounts,
            'emotionLabels'    => $emotionLabels,
            'emotionValues'    => $emotionValues,
            'idUjian'          => $idUjian,
            'idUjianPeserta'   => $idUjianPeserta,
            'menu_aktif'       => 'asesor.ujian',
        ]);
    }

    public function logExpressionData($idUjian, $idUjianPeserta)
    {
        $expressions = $this->prepareExpressions($idUjian, $idUjianPeserta);

        $expanded = $this->expandPerSecond($expressions);

        $page = request('page', 1);
        $perPage = 10;

        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $expanded->forPage($page, $perPage)->values(),
            $expanded->count(),
            $perPage,
            $page
        );

        $rows = $paginated->map(function ($item, $index) use ($paginated) {

            return [
                'no' => ($paginated->currentPage() - 1) * $paginated->perPage() + $index + 1,
                'timestamp' => $item->timestamp->format('d M Y H:i:s'),
                'time' => gmdate('i:s', $item->time),
                'session' => $item->session,
                'argumen' => $item->argumen,
                'attempt' => $item->attempt,
                'expression' => $item->expression,
                'confidence' => $item->confidence,
            ];
        });

        return response()->json([
            'data'         => $rows,
            'current_page' => $paginated->currentPage(),
            'last_page'    => $paginated->lastPage(),
            'total'        => $paginated->total(),
            'per_page'     => $paginated->perPage(),
        ]);
    }
}
