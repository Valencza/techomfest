<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\LogExpression;
use App\Models\LogExpressionReading;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Result;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianPesertaJawaban;
use App\Models\SesiTest;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    public function index()
    {
        $idUser = Auth::user()->id;
        $getUser = User::where('id', $idUser)->first();
        $getResult = Result::where('result.nama', 'LIKE', "%{$getUser->nama}%")
            ->where('result.email', 'LIKE', "%{$getUser->email}%")
            ->get();

        $data['datas'] = $getResult;
        $data['menu_aktif'] = 'peserta.result';

        return view('page.peserta.result.index', $data);
    }

    public function resultScratchExam1()
    {
        $cari = request('q');

        $queryResult = UjianPeserta::select(
            'users.nama',
            'users.email',
            'ujian.nama_ujian',
            'ujian_peserta.id',
            'ujian_peserta.ujian_id',
            'users.id as user_id',
            'ujian_peserta_jawaban.session',
        )
            ->join('users', 'users.id', 'ujian_peserta.user_id')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch')
            ->where('users.id', Auth::user()->id)
            ->groupBy(
                'ujian_peserta.id',
                'users.nama',
                'users.email',
                'ujian.nama_ujian',
                'ujian_peserta.ujian_id',
                'users.id',
                'ujian_peserta_jawaban.session',
            );

        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('ujian.nama_ujian', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $queryResult->paginate(100);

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
        $data['menu_aktif'] = 'peserta.result.scratch1';

        return view('page.peserta.result.scratchExam1', $data);
    }

    public function resultScratchExam2()
    {
        $cari = request('q');

        $queryResult = UjianPeserta::select(
            'users.nama',
            'users.email',
            'ujian.nama_ujian',
            'ujian_peserta.id',
            'ujian_peserta.ujian_id',
            'users.id as user_id',
            'ujian_peserta_jawaban.session',
        )
            ->join('users', 'users.id', 'ujian_peserta.user_id')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch1')
            ->where('users.id', Auth::user()->id)
            ->groupBy(
                'ujian_peserta.id',
                'users.nama',
                'users.email',
                'ujian.nama_ujian',
                'ujian_peserta.ujian_id',
                'users.id',
                'ujian_peserta_jawaban.session'
            );

        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('ujian.nama_ujian', 'like', '%' . $cari . '%');
            });
        }

        $getResult = $queryResult->paginate(100);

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
        $data['menu_aktif'] = 'peserta.result.scratch2';

        return view('page.peserta.result.scratchExam2', $data);
    }

    public function resultAdaptiveLearning()
    {
        $cari = request('q');

        $query = DB::table('result_adaptive')
            ->join('ujian_peserta', 'result_adaptive.id_ujian_peserta', '=', 'ujian_peserta.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->join('users', 'users.id', '=', 'result_adaptive.ujian_user_id')
            ->select(
                'result_adaptive.ujian_user_id',
                'users.nama as user_name',
                'result_adaptive.session',
                'ujian.id as ujian_id',
                'ujian.nama_ujian',
                'ujian_peserta.id as peserta_id',
                'ujian_peserta.ujian_id as ujian_ref_id',
                DB::raw('AVG(result_adaptive.nilai) as avg_nilai')
            )
            ->where('result_adaptive.ujian_user_id', Auth::id())
            ->where(function ($q) {
                $q->where('ujian.adaptive_learning', 1)
                    ->orWhere('ujian.type_latihan', 1)
                    ->orWhere('ujian_peserta.type_ujian', 'viat_map');
            })
            ->groupBy(
                'result_adaptive.ujian_user_id',
                'users.nama',
                'result_adaptive.session',
                'ujian.id',
                'ujian.nama_ujian',
                'ujian_peserta.id',
                'ujian_peserta.ujian_id'
            );

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', "%{$cari}%")
                    ->orWhere('ujian.nama_ujian', 'like', "%{$cari}%")
                    ->orWhere('result_adaptive.session', 'like', "%{$cari}%");
            });
        }

        $datas = $query
            ->orderBy('result_adaptive.session', 'desc')
            ->orderBy('ujian.nama_ujian', 'asc')
            ->paginate(100);

        return view('page.peserta.result.adaptive', [
            'datas' => $datas,
            'menu_aktif' => 'peserta.result.adaptive',
        ]);
    }

    public function resultSummary()
    {
        $cari = request('q');
        $session = request('s');

        $queryResult = UjianPeserta::select(
            'users.id as user_id',
            'users.nama',
            'users.email',
            'ujian.nama_ujian',
            'ujian_peserta.id',
            'ujian_peserta.ujian_id',
            'ujian_peserta_jawaban.id_soal_opsi_jawaban',
            'ujian_peserta_jawaban.session',
            'ujian_peserta_jawaban.created_at',
            DB::raw('AVG(ujian_peserta_jawaban.nilai) as avg')
        )
            ->join('users', 'users.id', 'ujian_peserta.user_id')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_peserta_jawaban', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.type_ujian', 'scratch3')
            ->where('users.id', Auth::user()->id)
            ->groupBy(
                'ujian_peserta.id',
                'users.id',
                'users.nama',
                'users.email',
                'ujian.nama_ujian',
                'ujian_peserta.ujian_id',
                'ujian_peserta_jawaban.id_soal_opsi_jawaban',
                'ujian_peserta_jawaban.session',
                'ujian_peserta_jawaban.created_at'
            )
            ->orderByDesc('ujian_peserta_jawaban.session')
            ->orderByDesc('ujian_peserta_jawaban.created_at');

        $listSession = UjianPesertaJawaban::join('ujian_peserta', 'ujian_peserta.id', '=', 'ujian_peserta_jawaban.id_ujian_peserta')
            ->where('ujian_peserta.user_id', Auth::id())
            ->where('ujian_peserta.type_ujian', 'scratch3')
            ->select('ujian_peserta_jawaban.session')
            ->distinct()
            ->orderBy('ujian_peserta_jawaban.session')
            ->pluck('session');


        if (!empty($cari)) {
            $queryResult->where(function ($query) use ($cari) {
                $query->where('ujian.nama_ujian', 'like', '%' . $cari . '%')
                    ->orWhere('ujian_peserta_jawaban.id_soal_opsi_jawaban', 'like', '%' . $cari . '%');
            });
        }

        if (!empty($session)) {
            $queryResult->where('ujian_peserta_jawaban.session', $session);
        }

        $getResult = $queryResult->paginate(100);

        $data['datas'] = $getResult;
        $data['sessions'] = $listSession;
        $data['selectedSession'] = $session;
        $data['menu_aktif'] = 'peserta.result.summary';

        return view('page.peserta.result.summary', $data);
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

        $typeUjian = $idPeserta->type_ujian;

        $menu_aktif = match ($typeUjian) {
            'scratch'  => 'peserta.result.scratch1',
            'scratch1' => 'peserta.result.scratch2',
            'viat_map' => 'peserta.result.adaptive',
            'scratch3' => 'peserta.result.summary',
            default    => 'peserta.result',
        };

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

        return view('page.peserta.result.log_expression', [
            'data'             => $data,
            'peserta'          => $peserta,
            'idPeserta'        => $idPeserta,
            'sessions'         => $sessions,
            'emotionCounts'    => $durationCounts,
            'emotionLabels'    => $emotionLabels,
            'emotionValues'    => $emotionValues,
            'idUjian'          => $idUjian,
            'idUjianPeserta'   => $idUjianPeserta,
            'menu_aktif'       => $menu_aktif,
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

    public function resultTest(Request $request)
    {
        $userId = Auth::id();
        $cari   = $request->input('q');

        $sesiTests = SesiTest::with(['jenisTest', 'material', 'jawabanPesertas'])
            ->where('id_user', $userId)
            ->whereIn('status', ['submitted', 'timeout'])
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->whereHas('jenisTest', function ($j) use ($cari) {
                        $j->where('nama', 'like', '%' . $cari . '%');
                    })
                        ->orWhereHas('material', function ($m) use ($cari) {
                            $m->where('name', 'like', '%' . $cari . '%');
                        });
                });
            })
            ->orderBy('waktu_selesai', 'desc')
            ->paginate(20)
            ->withQueryString();

        $data['sesiTests']  = $sesiTests;
        $data['menu_aktif'] = 'peserta.result.resultTest';

        return view('page.peserta.result.resultTest', $data);
    }
}
