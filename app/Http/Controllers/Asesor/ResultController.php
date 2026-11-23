<?php

namespace App\Http\Controllers\Asesor;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LogExpressionExport;
use App\Http\Controllers\Controller;
use App\Models\Claims;
use App\Models\LogExpression;
use App\Models\LogExpressionReading;
use App\Models\LogScratch;
use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianPesertaJawaban;
use App\Models\UjianSoal;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\JenisTest;
use App\Models\SesiTest;
use App\Models\Materials;
use App\Models\JawabanPeserta;

class ResultController extends Controller
{
    public function index()
    {
        $cari = request('q');
        $getResult = Result::orderBy('id', 'asc')
            ->orderBy('kelas', 'asc');

        if (!empty($cari)) {
            $getResult->where(function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('kelas', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%')
                    ->orWhere('lesson', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $getResult->paginate(25);

        $data['datas'] = $getResult;
        $data['menu_aktif'] = "asesor.result";

        return view('page.asesor.result.index', $data);
    }

    public function resultScratchExam1()
    {
        $cari = request('q');

        $queryResult = UjianPeserta::select(
            'ujian_peserta.id',
            'users.nama',
            'users.email',
            'ujian.nama_ujian',
            'ujian_peserta.id as id_ujian_peserta',
            'ujian_peserta.ujian_id',
            'users.id as user_id',
            'users.level',
            'ujian_peserta.type_ujian',
            'ujian_peserta_jawaban.session'
        )
            ->join('users', 'users.id', 'ujian_peserta.user_id')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch')
            ->groupBy('ujian_peserta.id', 'users.nama', 'users.email', 'ujian.nama_ujian', 'ujian_peserta.ujian_id', 'ujian_peserta_jawaban.session');

        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('level', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%')
                    ->orWhere('nama_ujian', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $queryResult->paginate(250);

        foreach ($getResult as $result) {
            $getScore = UjianPesertaJawaban::where('id_ujian_peserta', $result->id)
                ->where('ujian_user_id', $result->user_id)
                ->get();

            $rawScore = 0;
            $count = 0;
            foreach ($getScore as $i => $item) {
                $rawScore += $item->nilai;
                if ($i > 0) {
                    if ($getScore[$i - 1]->claims_id != $item->claims_id) {
                        $count++;
                    }
                } else {
                    $count++;
                }
            }

            $result->avg = count($getScore) > 0 ? $rawScore / $count : 0;
        }

        $data['datas'] = $getResult;
        $data['menu_aktif'] = 'asesor.result.scratch1';

        return view('page.asesor.result.scratchExam1', $data);
    }

    public function resultScratchExam2()
    {
        $cari = request('q');

        $queryResult = UjianPeserta::select(
            'ujian_peserta.id',
            'users.nama',
            'users.email',
            'ujian.nama_ujian',
            'ujian_peserta.id as id_ujian_peserta',
            'ujian_peserta.ujian_id',
            'users.id as user_id',
            'users.level',
            'ujian_peserta.type_ujian',
            'ujian_peserta_jawaban.session'
        )
            ->join('users', 'users.id', 'ujian_peserta.user_id')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch1')
            ->groupBy('ujian_peserta.id', 'users.nama', 'users.email', 'ujian.nama_ujian', 'ujian_peserta.ujian_id', 'ujian_peserta_jawaban.session');

        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('level', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%')
                    ->orWhere('nama_ujian', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $queryResult->paginate(250);

        foreach ($getResult as $result) {
            $getScore = UjianPesertaJawaban::where('id_ujian_peserta', $result->id)
                ->where('ujian_user_id', $result->user_id)
                ->get();

            $getSoal = UjianSoal::where('ujian_id', $result->ujian_id)
                ->join('claims', 'claims.id_material', '=', 'ujian_soal.id_material')
                ->get();

            $rawScore = 0;
            foreach ($getScore as $i => $item) {
                $rawScore += $item->nilai;
            }

            $result->avg = count($getScore) > 0 ? $rawScore / count($getSoal) : 0;
        }

        $data['datas'] = $getResult;
        $data['menu_aktif'] = 'asesor.result.scratch2';

        return view('page.asesor.result.scratchExam2', $data);
    }

    public function logScracthExam($type_ujian, $idUjianPeserta)
    {
        $findUjianPeserta = UjianPeserta::findOrFail($idUjianPeserta);
        $logScratch = LogScratch::select(
            'users.email',
            'log_scratch.end_time',
            DB::raw('COUNT(CASE WHEN toulmin = "claim" THEN 1 END) as claim_count'),
            DB::raw('COUNT(CASE WHEN toulmin = "ground" THEN 1 END) as ground_count'),
            DB::raw('COUNT(CASE WHEN toulmin = "warrant" THEN 1 END) as warrant_count'),
            DB::raw('SUM(time) as totalTime'),
        )
            ->join('users', 'users.id', 'log_scratch.user_id')
            ->where('user_id', $findUjianPeserta->user_id)
            ->where('id_ujian', $findUjianPeserta->ujian_id)
            ->where('type_ujian', $type_ujian)
            ->where('end_time', '!=',  NULL)
            ->groupBy('users.email', 'log_scratch.start_time', 'log_scratch.end_time', 'log_scratch.type_ujian')
            ->get();

        // $logScratch = $logScratch->groupBy('email')->map(function ($groups) {
        //     return $groups->groupBy(function($group) {
        //         return Carbon::parse($group->end_time)->toDateString();
        //     })->map(function ($dateGroup) {
        //         $first = $dateGroup->first();
        //         $first->action_count = $dateGroup->count();
        //         $first->totalTime = $dateGroup->sum(function($item) {
        //             return $item->time;
        //         });
        //         return $first;
        //     });
        // })->values();

        $scratch = $type_ujian == 'scratch' ? 'scratch1' : ($type_ujian == 'scratch1' ? 'scratch2' : '');
        $data['dataLog'] = $logScratch;
        $data['menu_aktif'] = 'asesor.result.' . $scratch;
        return view('page.asesor.result.logScratchExam', $data);
    }

    public function resultAdaptiveLearning(Request $request)
    {
        $cari  = $request->input('q');
        $mode  = $request->input('mode');
        $sessionFilter = $request->input('session');

        $applyModeFilter = function ($query) use ($mode) {
            if ($mode === 'adaptive') {
                $query->where('ujian.adaptive_learning', 1);
            } elseif ($mode === 'viatmap') {
                $query->where(function ($q) {
                    $q->where('ujian.type_latihan', 1)
                        ->orWhere(function ($qq) {
                            $qq->where('ujian_peserta.type_ujian', 'viat_map')
                                ->where('ujian.adaptive_learning', 0);
                        });
                });
            } else {
                $query->where(function ($q) {
                    $q->where('ujian.adaptive_learning', 1)
                        ->orWhere('ujian.type_latihan', 1)
                        ->orWhere('ujian_peserta.type_ujian', 'viat_map');
                });
            }
        };

        $query = DB::table('result_adaptive')
            ->join('ujian_peserta', 'result_adaptive.id_ujian_peserta', '=', 'ujian_peserta.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->join('users', 'users.id', '=', 'result_adaptive.ujian_user_id')
            ->select(
                'result_adaptive.ujian_user_id',
                'users.nama as user_name',
                'result_adaptive.session',
                'ujian.nama_ujian',
                DB::raw('MAX(result_adaptive.created_at) as latest_result_at'),
                DB::raw('AVG(result_adaptive.nilai) as avg_nilai')
            );

        $applyModeFilter($query);

        if ($sessionFilter !== null && $sessionFilter !== '') {
            $query->where('result_adaptive.session', $sessionFilter);
        }

        $query->groupBy(
            'result_adaptive.ujian_user_id',
            'users.nama',
            'result_adaptive.session',
            'ujian.nama_ujian'
        )->orderByDesc('latest_result_at');

        // filter keyword
        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('ujian.nama_ujian', 'like', "%{$cari}%")
                    ->orWhere('users.nama', 'like', "%{$cari}%")
                    ->orWhere('result_adaptive.ujian_user_id', 'like', "%{$cari}%")
                    ->orWhere('result_adaptive.session', 'like', "%{$cari}%");
            });
        }

        $sessionOptionsQuery = DB::table('result_adaptive')
            ->join('ujian_peserta', 'result_adaptive.id_ujian_peserta', '=', 'ujian_peserta.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->select('result_adaptive.session')
            ->distinct();

        $applyModeFilter($sessionOptionsQuery);

        $sessions = $sessionOptionsQuery
            ->orderBy('result_adaptive.session', 'asc')
            ->pluck('result_adaptive.session');

        $datas = $query->paginate(10);

        $data['datas'] = $datas;
        $data['sessions'] = $sessions;
        $data['selectedSession'] = $sessionFilter;
        $data['menu_aktif'] = 'asesor.result.adaptive';

        return view('page.asesor.result.adaptive', $data);
    }

    public function resultSummary()
    {
        $cari = request('q');
        $session = request('s');

        $queryResult = UjianPeserta::select(
            'users.id as user_id',
            'users.nama',
            'users.email',
            'users.level',
            'ujian.nama_ujian',
            'ujian_peserta.id',
            'ujian_peserta.ujian_id',
            'ujian_peserta_jawaban.id_soal_opsi_jawaban',
            'ujian_peserta_jawaban.session',
            DB::raw('COALESCE(TIMESTAMPDIFF(SECOND, ujian_peserta.mulai_dikerjakan, ujian_peserta.selesai_dikerjakan), 0) as waktu'),
            DB::raw('AVG(ujian_peserta_jawaban.nilai) as avg')
        )
            ->leftJoin('users', 'users.id', 'ujian_peserta.user_id')
            // ->leftJoin('result', 'result.email', '=', 'users.email')
            ->leftJoin('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->leftJoin('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch3')
            ->whereNotNull('ujian_peserta.selesai_dikerjakan')
            ->groupBy(
                'users.id',
                'users.nama',
                'users.email',
                'users.level',
                'ujian.nama_ujian',
                'ujian_peserta.id',
                'ujian_peserta.ujian_id',
                'ujian_peserta_jawaban.id_soal_opsi_jawaban',
                'ujian_peserta_jawaban.session',
                'ujian_peserta_jawaban.nilai'
            )
            ->orderBy('users.level', 'asc')->orderBy('users.nama', 'asc');

        $listSession = UjianPesertaJawaban::join('ujian_peserta', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch3')
            ->select('ujian_peserta_jawaban.session')->distinct()->orderBy('ujian_peserta_jawaban.session')->pluck('session');

        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('users.nama', 'like', '%' . $cari . '%')
                    ->orWhere('users.level', 'like', '%' . $cari . '%')
                    ->orWhere('users.email', 'like', '%' . $cari . '%')
                    ->orWhere('ujian.nama_ujian', 'like', '%' . $cari . '%')
                    ->orWhere('ujian_peserta_jawaban.id_soal_opsi_jawaban', 'like', '%' . $cari . '%');
            });
        }
        if (!empty($session)) $queryResult->where('ujian_peserta_jawaban.session', $session);

        $getResult = $queryResult->paginate(100);
        $data['datas'] = $getResult;
        $data['sessions'] = $listSession;
        $data['selectedSession'] = $session;
        $data['menu_aktif'] = 'asesor.result.summary';
        return view('page.asesor.result.summary', $data);
    }

    private function getArgumentField($item, $type)
    {
        if ($type === 'reading') {
            return match ((int) ($item->attempt ?? 0)) {
                1 => 'Pre-test',
                2 => 'Post-test',
                3 => 'Others',
                default => $item->attempt ?? '-',
            };
        }
        return $item->argumen ?? '~';
    }

    private function expandPerSecond($expressions, $type, $limit = 100000)
    {
        $result = [];
        $rowCount = 0;

        $grouped = collect($expressions)->groupBy(function ($item) {
            return ($item->nama ?? '-') . '|' . ($item->kelas ?? '-') . '|' .
                ($item->ujian ?? '-') . '|' . ($item->session ?? '-') . '|' . ($item->argument ?? '-');
        });

        foreach ($grouped as $key => $items) {
            [$nama, $kelas, $ujian, $session, $argument] = explode('|', $key);
            $items = collect($items)->sortBy([['time', 'asc'], ['created_at', 'asc'], ['expression', 'asc']])->values();

            foreach ($items as $i => $current) {
                $next  = $items[$i + 1] ?? null;
                $start = (int) $current->time;
                $end   = $next ? (int) $next->time : $start + 1;
                if ($end <= $start) $end = $start + 1;

                for ($j = 0; $j < ($end - $start); $j++) {
                    $rowCount++;
                    if ($rowCount > $limit) return null;
                    $result[] = (object)[
                        'timestamp'  => $current->created_at,
                        'time'       => $start + $j,
                        'nama'       => $nama,
                        'kelas'      => $kelas,
                        'ujian'      => $ujian,
                        'session'    => $session,
                        'argument'   => $current->argument ?? '-',
                        'expression' => $current->expression,
                        'confidence' => $current->confidence,
                    ];
                }
            }
        }

        return collect($result)->sortBy([['nama', 'asc'], ['ujian', 'asc'], ['session', 'asc'], ['time', 'asc']])->values();
    }

    private function getLogExpressionData(Request $request)
    {
        $type = $request->type ?? 'test';

        $table = $type === 'reading'
            ? 'log_expressions_reading'
            : 'log_expressions';


        $select = [
            $table.'.id',
            $table.'.user_id',
            $table.'.ujian_id',
            $table.'.session',
            $table.'.expression',
            $table.'.confidence',
            $table.'.time',
            $table.'.created_at',

            'users.nama',
            'users.level',
            'ujian.nama_ujian',
        ];

        if ($type === 'reading') {
            $select[] = $table . '.attempt';
        } else {
            $select[] = $table . '.argumen';
        }

        $query = DB::table($table)
            ->leftJoin('users', 'users.id', '=', $table.'.user_id')
            ->leftJoin('ujian', 'ujian.id', '=', $table.'.ujian_id')
            ->select($select);


        if ($request->class) {
            $query->where('users.level', $request->class);
        }


        $uids = array_filter((array) $request->uid);

        if (!empty($uids)) {
            $query->whereIn(
                $table.'.ujian_id',
                $uids
            );
        }


        if ($request->s) {
            $query->where(
                $table.'.session',
                $request->s
            );
        }


        if ($type === 'reading' && $request->attempt) {

            $map = [
                'pre'=>1,
                'post'=>2
            ];

            if(isset($map[$request->attempt])){
                $query->where(
                    $table.'.attempt',
                    $map[$request->attempt]
                );
            }
        }


        if ($request->q) {

            $query->where(function($q) use ($request,$table){

                $q->where(
                    'users.nama',
                    'like',
                    "%{$request->q}%"
                )
                ->orWhere(
                    $table.'.expression',
                    'like',
                    "%{$request->q}%"
                );

            });

        }


        return $query;
    }

    private function buildRekap($datas, $type): \Illuminate\Support\Collection
    {
        return collect($datas)->groupBy(function ($item) {
            return $item->nama . '|' . $item->level . '|' . $item->nama_ujian . '|' .
                $item->session . '|' . $item->argument;
        })->map(function ($items, $key) {
            [$nama, $kelas, $ujian, $session, $argument] = explode('|', $key);
            $emotions = ['angry', 'disgust', 'fear', 'happy', 'neutral', 'sad', 'surprise'];
            $row = compact('nama', 'kelas', 'ujian', 'session', 'argument');
            foreach ($emotions as $e) {
                $row[$e] = $items->where('expression', $e)->count();
            }
            return (object) $row;
        })->values();
    }

    // ujian dr log_expressions + log_expressions_reading, sesuai filter class yang diberikan
    private function getUjianOptionsForBothTypes(?string $class = null)
    {
        $ujianTest = DB::table('log_expressions as le')
            ->join('users as u', 'le.user_id', '=', 'u.id')
            ->join('ujian as uj', 'le.ujian_id', '=', 'uj.id')
            ->when($class, fn($q) => $q->where('u.level', $class))
            ->select('uj.id', 'uj.nama_ujian');

        $ujianReading = DB::table('log_expressions_reading as le')
            ->join('users as u', 'le.user_id', '=', 'u.id')
            ->join('ujian as uj', 'le.ujian_id', '=', 'uj.id')
            ->when($class, fn($q) => $q->where('u.level', $class))
            ->select('uj.id', 'uj.nama_ujian');

        return $ujianTest->unionAll($ujianReading)
            ->distinct()
            ->orderBy('nama_ujian')
            ->pluck('nama_ujian', 'id');
    }

    // session dr log_expressions + log_expressions_reading, sesuai filter class yang diberikan
    private function getSessionOptionsForBothTypes(?string $class = null)
    {
        $sessionTest = DB::table('log_expressions as le')
            ->join('users as u', 'le.user_id', '=', 'u.id')
            ->when($class, fn($q) => $q->where('u.level', $class))
            ->select('le.session');

        $sessionReading = DB::table('log_expressions_reading as le')
            ->join('users as u', 'le.user_id', '=', 'u.id')
            ->when($class, fn($q) => $q->where('u.level', $class))
            ->select('le.session');

        return $sessionTest
            ->union($sessionReading)
            ->orderBy('session')
            ->pluck('session');
    }

    public function logExpression(Request $request)
    {
        if ($request->export == 1) {
            return $this->exportLogExpression($request);
        }

        $type          = $request->type ?? 'test';
        $argumentLabel = $type === 'reading' ? 'Attempt' : 'Argumen';

        $table = (new ($type === 'reading' ? LogExpressionReading::class : LogExpression::class))->getTable();
        $query = $this->getLogExpressionData($request);

        $query->orderByRaw('LOWER(users.nama) asc')
            ->orderBy($table . '.created_at', 'asc');
        $datas = collect();

        foreach ($query->cursor() as $item) {

            $datas->push((object)[

                'nama'       => $item->nama ?? '-',
                'level'      => $item->level ?? '-',
                'nama_ujian' => $item->nama_ujian ?? '-',
                'session'    => $item->session,
                'argument'   => $this->getArgumentField($item,$type),
                'expression' => $item->expression,
                'confidence' => $item->confidence,
                'time'       => $item->time,
                'created_at' => $item->created_at,

            ]);

        }

        $rekap = $this->buildRekap($datas, $type);

        if ($request->ajax()) {
            $emotions = ['angry', 'disgust', 'fear', 'happy', 'neutral', 'sad', 'surprise'];
            if ($request->class) {
                $cls = $request->class;
                $clsRekap = $rekap->where('kelas', $cls)->values();
                $totalSiswa = $clsRekap->pluck('nama')->unique()->count();
                $totalSesi  = $clsRekap->pluck('session')->unique()->count();
                $emotionTotals = [];

                foreach ($emotions as $em) {
                    $emotionTotals[$em] = $clsRekap->sum($em);
                }

                $totalEmo = array_sum($emotionTotals);
                $dominantEmo = $totalEmo > 0
                    ? array_search(max($emotionTotals), $emotionTotals)
                    : 'neutral';
                $dominantPct = $totalEmo > 0
                    ? round(
                        $emotionTotals[$dominantEmo] / $totalEmo * 100,
                        1
                    )
                    : 0;

                return response()->json([
                    'classes' => [$cls],
                    'classStats' => [
                        $cls => [
                            'totalSiswa'  => $totalSiswa,
                            'totalSesi'   => $totalSesi,
                            'dominantEmo' => $dominantEmo,
                            'dominantPct' => $dominantPct,
                            'rows'        => $clsRekap,
                        ]
                    ],
                    'ujians'   => $this->getUjianOptionsForBothTypes($cls),
                    'sessions' => $this->getSessionOptionsForBothTypes($cls), // <-- tambahin ini
                ]);
            }
            return response()->json([
                'classes'    => [],
                'classStats' => [],
                'ujians'     => [],
                'sessions'   => [],
            ]);
        }

        $model = $type === 'reading'
            ? LogExpressionReading::class
            : LogExpression::class;

        $classes = $model::query()
            ->join('users', 'users.id', '=', $table . '.user_id')
            ->select('users.level')
            ->whereNotNull('users.level')
            ->distinct()
            ->orderBy('users.level')
            ->pluck('users.level');

        $querySession = $model::query();

        if ($request->class) {
            $querySession->whereHas(
                'user',
                fn($q) =>
                $q->where('level', $request->class)
            );
        }

        $uids = array_filter((array) $request->uid);

        if (!empty($uids)) {
            $querySession->whereIn('ujian_id', $uids);
        }

        if ($type === 'reading' && $request->attempt) {
            $map = ['pre' => 1, 'post' => 2];

            if (isset($map[$request->attempt])) {
                $querySession->where('attempt', $map[$request->attempt]);
            }
        }

        $sessions = $querySession
            ->select('session')
            ->distinct()
            ->orderBy('session')
            ->pluck('session');

        $ujians = $this->getUjianOptionsForBothTypes($request->class);

        return view('page.asesor.result.logExpressions', [
            'sessions'      => $sessions,
            'classes'       => $classes,
            'ujians'        => $ujians,
            'type'          => $type,
            'argumentLabel' => $argumentLabel,
            'menu_aktif'    => 'asesor.result.logExpressions',
        ]);
    }

    public function exportLogExpression(Request $request)
    {
        $type = $request->type ?? 'test';
        $uids = array_filter((array) $request->uid);

        if (!$request->filled('class') && empty($uids) && !$request->filled('s')) {
            return redirect()->back()->with('notif', '
                <div class="alert alert-danger">
                    Please select at least one filter (Class, Exam, or Session) before exporting.
                </div>
            ');
        }

        $table = $type === 'reading' ? 'log_expressions_reading' : 'log_expressions';

        $query = $this->getLogExpressionData($request)
            ->orderByRaw('LOWER(users.nama) asc')
            ->orderBy($table . '.created_at', 'asc');

        $raw = $query->cursor()->map(function ($item) use ($type) {
            return (object)[
                'nama'       => $item->nama ?? '-',
                'kelas'      => $item->level ?? '-',
                'ujian'      => $item->nama_ujian ?? '-',
                'session'    => $item->session,
                'expression' => $item->expression,
                'confidence' => $item->confidence,
                'argument'   => $this->getArgumentField($item,$type),
                'time'       => $item->time,
                'date'       => $item->created_at ? Carbon::parse($item->created_at)->format('Y-m-d H:i:s') : '-',
                'created_at' => $item->created_at ? Carbon::parse($item->created_at) : null,
            ];
        })->collect();

        if ($raw->isEmpty()) {
            return redirect()->back()->with('notif', '<div class="alert alert-warning">No data available for the selected filters.</div>');
        }
        if ($raw->count() > 10000) {
            return redirect()->back()->with('notif', '<div class="alert alert-danger">The data is too large to export at once. Please narrow down your filters.</div>');
        }

        $filled = $this->expandPerSecond($raw, $type, 100000);
        if ($filled === null) {
            return redirect()->back()->with('notif', '<div class="alert alert-danger">Filled result is too large. Please apply more specific filters.</div>');
        }

        $kelas = strtoupper(str_replace([' ', '/'], '_', $request->class ?? 'ALL_CLASS'));
        $uids  = array_filter((array) $request->uid);
        if (!empty($uids)) {
            if (count($uids) === 1) {
                $ujianName = Ujian::find($uids[0])?->nama_ujian;
                $ujian = $ujianName ? strtoupper(str_replace([' ', '/'], '_', $ujianName)) : 'UNKNOWN_UJIAN';
            } else {
                $ujian = 'MULTI_UJIAN';
            }
        } else {
            $ujian = 'ALL_UJIAN';
        }

        $filename = "{$kelas}_{$ujian}_" . strtoupper($type) . "_" . now()->format('Ymd_His') . ".xlsx";
        return Excel::download(new LogExpressionExport($raw, $filled, $type), $filename);
    }

    public function resultTest(Request $request)
    {
        $cari        = $request->input('q');
        $idJenisTest = $request->input('id_jenis_test');
        $idMaterial  = $request->input('id_material');

        $jenisTests = JenisTest::orderBy('nama')->get();
        $materials  = collect();

        // Load materials sesuai jenis test yang dipilih (lewat pivot jenis_test_materi)
        if ($idJenisTest) {
            $materials = Materials::whereHas('jenisTestMateris', function ($q) use ($idJenisTest) {
                $q->where('id_jenis_test', $idJenisTest);
            })->orderBy('name')->get();
        }

        $query = SesiTest::with(['user', 'jenisTest', 'material'])
            ->whereIn('status', ['submitted', 'timeout'])
            ->orderBy('waktu_selesai', 'desc');

        if ($idJenisTest) {
            $query->where('id_jenis_test', $idJenisTest);
        }

        if ($idMaterial) {
            $query->where('id_material', $idMaterial);
        }

        if (!empty($cari)) {
            $query->whereHas('user', function ($u) use ($cari) {
                $u->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%');
            });
        }

        $sesiTests = $query->paginate(20)->withQueryString();

        $data['sesiTests']   = $sesiTests;
        $data['jenisTests']  = $jenisTests;
        $data['materials']   = $materials;
        $data['idJenisTest'] = $idJenisTest;
        $data['idMaterial']  = $idMaterial;
        $data['menu_aktif']  = 'asesor.result.resultTest';

        return view('page.asesor.result.resultTest', $data);
    }

    public function detail($id)
    {
        $sesi = SesiTest::with(['user', 'jenisTest', 'material'])
            ->findOrFail($id);

        $jawabans = JawabanPeserta::with([
            'soalTest',
            'soalTest.kunciJawaban',
            'opsiDipilih',
        ])
            ->where('id_sesi', $id)
            ->get()
            ->sortBy('soalTest.urutan')
            ->map(function ($jawaban) {
                return [
                    'urutan'          => $jawaban->soalTest->urutan ?? '-',
                    'pertanyaan'      => $jawaban->soalTest->pertanyaan ?? '-',
                    'bobot'           => $jawaban->soalTest->bobot ?? 0,
                    'jawaban_peserta' => $jawaban->opsiDipilih->teks_opsi ?? null,
                    'kunci_jawaban'   => $jawaban->soalTest->kunciJawaban->teks_opsi ?? null,
                    'nilai_didapat'   => $jawaban->nilai_didapat,
                ];
            })
            ->values();

        $data['sesi']       = $sesi;
        $data['jawabans']   = $jawabans;
        $data['menu_aktif'] = 'asesor.result.resultTest';

        return view('page.asesor.result.detail', $data);
    }

    public function reset($idSesi)
    {
        $sesi = SesiTest::with('jawabanPesertas')->findOrFail($idSesi);

        DB::transaction(function () use ($sesi) {
            $sesi->jawabanPesertas()->forceDelete();
            $sesi->forceDelete();
        });

        return redirect()->back()
            ->with('notif', 'Sesi peserta <strong>' . ($sesi->user->nama ?? '-') . '</strong> berhasil direset. Peserta dapat mengerjakan test kembali.');
    }
}
