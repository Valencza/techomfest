<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cluster;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ClusterController extends Controller
{
    protected string $pythonUrl;

    public function __construct()
    {
        $this->pythonUrl = env('PYTHON_API_URL', 'http://127.0.0.1:5000');
    }

    private function fetchPython(string $endpoint): ?array
    {
        try {
            $response = Http::timeout(10)->get($this->pythonUrl . $endpoint);
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::warning("Python API [{$endpoint}] tidak bisa dihubungi: " . $e->getMessage());
        }
        return null;
    }

    public function index(Request $request)
    {
        $query = Cluster::query();

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('nama_ujian')) {
            $query->where('nama_ujian', $request->nama_ujian);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $countClaster1 = (clone $query)->where('cluster_label', '0')->count();
        $countClaster2 = (clone $query)->where('cluster_label', '1')->count();
        $countClaster3 = (clone $query)->where('cluster_label', '2')->count();
        $countClaster4 = (clone $query)->where('cluster_label', '3')->count();
        $countClaster5 = (clone $query)->where('cluster_label', '4')->count();
        $countClaster6 = (clone $query)->where('cluster_label', '5')->count();
        $countClaster7 = (clone $query)->where('cluster_label', '6')->count();
        $countClaster8 = (clone $query)->where('cluster_label', '7')->count();
        $countClaster9 = (clone $query)->where('cluster_label', '8')->count();

        $getDatas = $query->paginate(10)->appends($request->all());

        $countPerCluster = $query->select('cluster_label', DB::raw('count(*) as total'))
            ->groupBy('cluster_label')
            ->pluck('total', 'cluster_label');

        if (Auth::user()->level == '1') {
            $menu_aktif = "admin.dashboard";
        } elseif (Auth::user()->level == '2') {
            $menu_aktif = "asesor.dashboard";
        }

        $list_kelas   = Cluster::select('kelas')->distinct()->pluck('kelas');
        $list_ujian   = Cluster::select('nama_ujian')->distinct()->pluck('nama_ujian');
        $list_tanggal = Cluster::select('tanggal')->distinct()->pluck('tanggal');

        $jsonPath   = public_path('img/clustering/clustering_result.json');
        $clustering = null;
        if (File::exists($jsonPath)) {
            $jsoncontent = File::get($jsonPath);
            $clustering  = json_decode($jsoncontent, true);
        }

        $totalSiswa        = User::whereNotIn('level', ['1', '2'])->count();
        $avgConfidentScore = $getDatas->avg('Confident_Score') ?? 0;

        $listKelasGrafik = User::whereNotIn('level', ['1', '2'])
            ->whereNotNull('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $materialId    = $request->input('material_id') ? (int) $request->input('material_id') : null;
        $materialParam = $materialId ? '&material_id=' . $materialId : '';

        $kelasGrafik = $request->input('kelas_grafik', '');
        $kelasParam  = $kelasGrafik ? '&kelas=' . urlencode($kelasGrafik) : '';

        $baseParam = ltrim($kelasParam . $materialParam, '&');

        $pythonData    = $this->fetchPython('/api/dashboard-summary');
        $logStats      = $this->fetchPython('/api/log-stats');
        $nilaiStats    = $this->fetchPython('/api/nilai-stats');

        $totalStepData = $this->fetchPython(
            '/api/total-step?limit=1000' . $kelasParam . $materialParam
        );

        $chartData = $this->fetchPython(
            '/api/chart-data' . ($baseParam ? '?' . $baseParam : '')
        );

        $sankeyLinks           = $chartData['sankey_links']             ?? [];
        $sankeyStepPost        = $chartData['sankey_step_post']         ?? [];
        $sankeyTimePost        = $chartData['sankey_time_post']         ?? [];
        $sankeyStepTimePost    = $chartData['sankey_step_time_post']    ?? [];
        $sankeyPreBehaviorPost = $chartData['sankey_pre_behavior_post'] ?? [];
        $sankeyPreSumpoinPost  = $chartData['sankey_pre_sumpoin_post']  ?? [];

        $modeRegresi  = $request->input('mode_regresi', '');
        $regresiParam = $baseParam . ($modeRegresi ? '&mode=' . urlencode($modeRegresi) : '');
        $regresiNilai = $this->fetchPython(
            '/api/regresi-nilai' . ($regresiParam ? '?' . $regresiParam : '')
        );
        $vizRegresiNilai = $regresiNilai['data'] ?? [];

        $kmeansK     = $request->input('kmeans_k', 3);
        $kmeansParam = $baseParam . '&k=' . $kmeansK;
        $kmeansData  = $this->fetchPython('/api/kmeans-clustering?' . $kmeansParam);
        $vizKmeans   = $kmeansData ?? [];

        // ── Ringkasan ─────────────────────────────────────────────────────────
        $logSummary   = $pythonData['log_summary']  ?? [];
        $logTrend     = $pythonData['log_trend']     ?? [];
        $nilaiSummary = $pythonData['nilai_summary'] ?? [];

        $totalStepSummary    = $totalStepData['summary']    ?? [];
        $totalStepPerUser    = $totalStepData['per_user']    ?? [];
        $totalStepDistribusi = $totalStepData['distribusi']  ?? [];
        $totalStepTopAktif   = $totalStepData['top_aktif']   ?? [];

        $vizGroundDist  = $logStats['distribusi_ground']  ?? [];
        $vizWarrantDist = $logStats['distribusi_warrant'] ?? [];
        $vizNilaiStats  = $nilaiStats['statistik']         ?? [];
        $vizPerMaterial = $nilaiStats['per_material']      ?? [];

        $vizStepDistribusi = $totalStepDistribusi;
        $vizLogTrend       = $logTrend;

        $vizRegresiData = collect($totalStepPerUser)
            ->filter(fn($u) => ($u['total_step'] ?? 0) > 0 && ($u['total_waktu_detik'] ?? 0) > 0)
            ->values()
            ->toArray();

        $vizKategoriPeserta = $chartData['viz_kategori_peserta'] ?? [];

        foreach (['Ideal', 'Normal', 'Gaming', 'Struggling', 'Uncategorized'] as $k) {
            if (!isset($vizKategoriPeserta[$k])) {
                $vizKategoriPeserta[$k] = [
                    'jumlah'    => 0,
                    'avg_step'  => 0,
                    'avg_waktu' => 0,
                    'poin'      => ['Ideal' => 8, 'Normal' => 6, 'Gaming' => 4, 'Struggling' => 2, 'Uncategorized' => 0][$k],
                ];
            }
        }

        // ── Nilai per kelas (dari DB Laravel) ─────────────────────────────────
        $allKelas = User::whereNotIn('level', ['1', '2'])
            ->whereNotNull('level')
            ->when($kelasGrafik, fn($q) => $q->where('level', $kelasGrafik))
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $vizNilaiPerKelas = $allKelas->map(function ($kelas) use ($materialId) {
            $inittest = DB::table('inittest')
                ->join('users', 'users.id', '=', 'inittest.user_id')
                ->where('users.level', $kelas)
                ->avg('inittest.inittest');

            $pretestQ = DB::table('pretest')
                ->join('users', 'users.id', '=', 'pretest.user_id')
                ->where('users.level', $kelas);
            if ($materialId) {
                $pretestQ->where('pretest.id_material', $materialId);
            }
            $pretest = $pretestQ->avg('pretest.pretest');

            $posttestQ = DB::table('posttest')
                ->join('users', 'users.id', '=', 'posttest.user_id')
                ->where('users.level', $kelas);
            if ($materialId) {
                $posttestQ->where('posttest.id_material', $materialId);
            }
            $posttest = $posttestQ->avg('posttest.posttest');

            $marsi = DB::table('marsi')
                ->join('users', 'users.id', '=', 'marsi.user_id')
                ->where('users.level', $kelas)
                ->avg('marsi.marsi');

            return [
                'level'    => $kelas,
                'inittest' => $inittest ? round((float) $inittest, 2) : '—',
                'pretest'  => $pretest  ? round((float) $pretest,  2) : '—',
                'posttest' => $posttest ? round((float) $posttest, 2) : '—',
                'marsi'    => $marsi    ? round((float) $marsi,    2) : '—',
            ];
        })->toArray();

        return view('page.dashboard', compact(
            'menu_aktif',
            'getDatas',
            'list_kelas',
            'list_ujian',
            'list_tanggal',
            'countClaster1',
            'countClaster2',
            'countClaster3',
            'countClaster4',
            'countClaster5',
            'countClaster6',
            'countClaster7',
            'countClaster8',
            'countClaster9',
            'countPerCluster',
            'clustering',
            'totalSiswa',
            'avgConfidentScore',
            'logSummary',
            'logTrend',
            'nilaiSummary',
            'totalStepSummary',
            'totalStepPerUser',
            'totalStepDistribusi',
            'totalStepTopAktif',
            'vizGroundDist',
            'vizWarrantDist',
            'vizPerMaterial',
            'vizNilaiStats',
            'vizStepDistribusi',
            'vizLogTrend',
            'vizRegresiData',
            'vizKategoriPeserta',
            'vizNilaiPerKelas',
            'sankeyLinks',
            'sankeyStepPost',
            'sankeyTimePost',
            'sankeyStepTimePost',
            'sankeyPreBehaviorPost',
            'sankeyPreSumpoinPost',
            'listKelasGrafik',
            'kelasGrafik',
            'vizRegresiNilai',
            'modeRegresi',
            'vizKmeans',
            'kmeansK',
            'materialId',       
        ));
    }

    public function refresh()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer zDBgnyvDZxoDrvmxo4Lp0mreNU8pKa'
        ])->get('http://127.0.0.1:5000/run_kmeans');

        $redirectRoute = Auth::user()->level == '1' || Auth::user()->level == '2'
            ? 'admin.dashboard.index'
            : 'asesor.dashboard.index';

        if ($response->successful()) {
            $data = $response->json();
            if ($data['status'] === 'success') {
                $path = public_path('img/clustering/clustering_result.json');
                File::ensureDirectoryExists(dirname($path));
                File::put($path, json_encode([
                    'best_k'       => $data['best_k'],
                    'best_score'   => $data['best_score'],
                    'interpretasi' => $data['interpretasi']
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                return redirect()->route($redirectRoute)->with([
                    'status' => 'K-Means clustering berhasil dijalankan. Hasil clustering telah diperbarui.'
                ]);
            } else {
                return redirect()->route($redirectRoute)->with('error', 'Gagal: ' . $data['message']);
            }
        } else {
            return redirect()->route($redirectRoute)->with('error', 'Gagal mengakses Flask');
        }
    }

    public function storeDate(Request $request)
    {
        $request->validate(['new_date' => 'required|date']);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer zDBgnyvDZxoDrvmxo4Lp0mreNU8pKa'
            ])->post('http://127.0.0.1:5000/dates', [
                'date' => $request->input('new_date'),
            ]);

            if ($response->successful()) {
                return response()->json(['success' => true]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $response->json('error') ?? 'Gagal menyimpan tanggal ke Flask'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke Flask: ' . $e->getMessage()
            ]);
        }
    }

    public function clusterCustom()
    {
        if (Auth::user()->level == '1') {
            $menu_aktif = "admin.dashboardCustom";
        } elseif (Auth::user()->level == '2') {
            $menu_aktif = "asesor.dashboardCustom";
        }

        return view('page.dashboardCustom', compact('menu_aktif'));
    }
}
