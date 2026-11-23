<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\LogExpression;
use App\Models\CameraConfig;
use App\Models\Peserta;
use App\Models\KategoriPeserta;
use App\Models\Soal;
use App\Models\Log;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianPesertaJawaban;
use App\Models\UjianSoal;
use App\Models\User;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Claims;
use App\Models\Feedback;
use App\Models\Result;
use App\Models\Lesson;
use App\Models\Materials;
use App\Models\Bacaan;
use App\Models\Badge;
use App\Models\LogScratch;
use App\Models\LogSummary;
use App\Models\Task;
use App\Models\Mission;
use App\Models\SetupPoint;
use App\Models\UserTask;
use App\Models\UserMission;
use App\Models\Profile;
use App\Models\Level;
use App\Models\PracticeLog;
use App\Models\ResultAdaptive;
use App\Models\UserBadge;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Str;
use Google\Client;
use Google\Service\Drive;
use App\Jobs\UploadExpressionImageToDrive;

class UjianController extends Controller
{
    private function getCameraConfig()
    {
        return CameraConfig::first() ?? (object) [
            'interval_ms' => 1000,
            'score_threshold' => 0.50,
            'min_confidence' => 0.60,
            'save_interval_ms' => 1000,
            'save_on_change_only' => true,
            'max_retry' => 3,
        ];
    }

    public function index()
    {
        $idUser = Auth::user()->id;

        $typeMapping = [
            0 => 'viat_map',
            1 => 'scratch',
            2 => 'scratch1',
            4 => 'scratch3',
        ];

        $getViatMapUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->join('ujian_soal', 'ujian.id', '=', 'ujian_soal.ujian_id')
            ->join(DB::raw("
                (
                    SELECT id_material, MIN(id_bacaan) as id_bacaan, soal_bacaan
                    FROM bacaan
                    GROUP BY id_material, soal_bacaan
                ) as bacaan
            "), 'ujian_soal.id_material', '=', 'bacaan.id_material')
            ->join('materials', 'bacaan.id_material', '=', 'materials.id')
            ->where('users.id', $idUser)
            ->where(function ($query) use ($typeMapping) {
                foreach ($typeMapping as $kode => $typeUjian) {
                    $query->orWhere(function ($query) use ($kode, $typeUjian) {
                        $query->where('ujian_peserta.type_ujian', '=', $typeUjian)
                            ->where('ujian.type_latihan', '=', $kode);
                    });
                }
            })
            ->whereNull('ujian.battle_exam')
            ->select(
                'ujian.id as ujian_id',
                'ujian.nama_ujian',
                'ujian_peserta.status',
                'ujian_peserta.type_ujian',
                'ujian_peserta.id as ujian_peserta_id',
                'ujian_peserta.last_activity',
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.id_bacaan) as bacaan_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.soal_bacaan) as soal_bacaan'),
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.id_material ORDER BY bacaan.id_bacaan) as material_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT materials.name ORDER BY bacaan.id_bacaan) as material_names')
            )
            ->groupBy(
                'ujian.id',
                'ujian.nama_ujian',
                'ujian_peserta.status',
                'ujian_peserta.type_ujian',
                'ujian_peserta.id',
                'ujian_peserta.last_activity'
            )
            // ->distinct()
            ->get();

        $getOtherUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->leftJoin('ujian_soal', 'ujian.id', '=', 'ujian_soal.ujian_id')
            ->leftjoin(DB::raw("
                (
                    SELECT id_material, MIN(id_bacaan) as id_bacaan, soal_bacaan
                    FROM bacaan
                    GROUP BY id_material, soal_bacaan
                ) as bacaan
            "), 'ujian_soal.id_material', '=', 'bacaan.id_material')
            ->join('materials', 'bacaan.id_material', '=', 'materials.id')
            ->where('users.id', $idUser)
            ->whereNotIn('ujian_peserta.type_ujian', ['viat_map', 'scratch', 'scratch1', 'scratch3'])
            ->select(
                'ujian.id as ujian_id',
                'ujian.nama_ujian',
                'ujian_peserta.status',
                'ujian_peserta.type_ujian',
                'ujian_peserta.id as ujian_peserta_id',
                'ujian_peserta.last_activity',
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.id_bacaan) as bacaan_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.soal_bacaan) as soal_bacaan'),
                DB::raw('GROUP_CONCAT(DISTINCT bacaan.id_material ORDER BY bacaan.id_bacaan) as material_ids'),
                DB::raw('GROUP_CONCAT(DISTINCT materials.name ORDER BY bacaan.id_bacaan) as material_names')
            )
            ->groupBy(
                'ujian.id',
                'ujian.nama_ujian',
                'ujian_peserta.status',
                'ujian_peserta.type_ujian',
                'ujian_peserta.id',
                'ujian_peserta.last_activity'
            )
            // ->distinct()
            ->get();

        $mergedData = $getViatMapUjian->concat($getOtherUjian);

        $groupedDataUjian = $mergedData->groupBy('ujian_id');
        $data['datas'] = $groupedDataUjian;
        $data['menu_aktif'] = "peserta.ujian";
        return view('page.peserta.ujian.index', $data);
    }

    public function ikuti($idUjian)
    {
        $idUser = Auth::user()->id;

        $getDataUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->where('users.id', $idUser)
            ->where('ujian_peserta.id', $idUjian)
            ->select(
                'ujian_peserta.*',
                'ujian.waktu AS waktu_pengerjaan'
            )
            ->first();

        if ($getDataUjian->status == 0) {
            $now = Carbon::now('Asia/Jakarta');
            $updateStatusUjian = UjianPeserta::whereId($getDataUjian->id)
                ->update([
                    'status' => 1,
                    'mulai_dikerjakan' => $now,
                    'last_activity' => $now,
                    // 'selesai_dikerjakan'=> Carbon::now()->addMinutes($getDataUjian->waktu_pengerjaan),
                ]);

            return redirect()->route('peserta.ujian.viewSoal', $getDataUjian->id);
        } elseif ($getDataUjian->status == 1) {
            return redirect()->route('peserta.ujian.viewSoal', $getDataUjian->id);
        } else if ($getDataUjian->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }
    }

    public function scratch($idUjian)
    {
        $idUser = Auth::user()->id;

        $getDataUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->where('users.id', $idUser)
            ->where('ujian_peserta.id', $idUjian)
            ->select(
                'ujian_peserta.*',
                'ujian.waktu AS waktu_pengerjaan'
            )
            ->first();

        if ($getDataUjian->status == 0) {
            $now = Carbon::now('Asia/Jakarta');
            $updateStatusUjian = UjianPeserta::whereId($getDataUjian->id)
                ->update([
                    'status' => 1,
                    'mulai_dikerjakan' => $now,
                    'last_activity' => $now,
                    // 'selesai_dikerjakan'=> Carbon::now()->addMinutes($getDataUjian->waktu_pengerjaan),
                ]);

            return redirect()->route('peserta.ujian.soalScratch', $getDataUjian->id);
        } elseif ($getDataUjian->status == 1) {
            return redirect()->route('peserta.ujian.soalScratch', $getDataUjian->id);
        } else if ($getDataUjian->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }
    }

    public function viat_map($idUjian)
    {
        $idUser = Auth::user()->id;

        $getDataUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->where('users.id', $idUser)
            ->where('ujian_peserta.id', $idUjian)
            ->select(
                'ujian_peserta.*',
                'ujian.waktu AS waktu_pengerjaan',
                'ujian.battle_exam',
            )
            ->first();

        if ($getDataUjian->status == 0) {
            $now = Carbon::now('Asia/Jakarta');

            UjianPeserta::whereId($getDataUjian->id)->update([
                'status' => 1,
                'mulai_dikerjakan' => $now,
                'last_activity' => $now,
                'session' => DB::raw('session + 1'),
            ]);

            if ($getDataUjian->battle_exam != null) {
                UjianPeserta::where('id', $getDataUjian->id)->update([
                    'selesai_dikerjakan' => $now->copy()->addMinutes($getDataUjian->waktu_pengerjaan),
                ]);
            }

            $getSoalUjian = UjianSoal::where('ujian_soal.ujian_id', $getDataUjian->ujian_id)
                ->join('materials', 'ujian_soal.id_material', '=', 'materials.id')
                ->leftJoin('claims', function ($join) {
                    $join->on('materials.id', '=', 'claims.id_material')
                        ->whereNull('claims.deleted_at');
                })
                ->leftJoin('bacaan', 'claims.id_latihan', '=', 'bacaan.id_latihan')
                ->select(
                    'ujian_soal.ujian_id',
                    'claims.id AS claim_id',
                    'claims.claim',
                    'claims.id_latihan',
                    'claims.id_lesson',
                    'materials.id AS id_material',
                    'bacaan.soal_bacaan'
                )
                ->get();

            $addPracticeLog = PracticeLog::create([
                'id_ujian_peserta' => $idUjian,
                'mulai_dikerjakan' => $now,
            ]);

            return redirect()->to(route('peserta.ujian.soalViatmap', $getDataUjian->id) . '?fresh_session=1');
        } elseif ($getDataUjian->status == 1) {
            return redirect()->route('peserta.ujian.soalViatmap', $getDataUjian->id);
        } else if ($getDataUjian->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }
    }

    public function summary($idUjian)
    {
        $idUser = Auth::user()->id;

        $getDataUjian = UjianPeserta::join('users', 'ujian_peserta.user_id', '=', 'users.id')
            ->join('ujian', 'ujian_peserta.ujian_id', '=', 'ujian.id')
            ->where('users.id', $idUser)
            ->where('ujian_peserta.id', $idUjian)
            ->select(
                'ujian_peserta.*',
                'ujian.waktu AS waktu_pengerjaan'
            )
            ->first();

        if (!$getDataUjian) {
            return redirect()->route('peserta.ujian.index')
                ->with('error', 'Data ujian tidak ditemukan.');
        }

        if ($getDataUjian->status == 0) {
            $now = Carbon::now('Asia/Jakarta');

            UjianPeserta::whereId($getDataUjian->id)->update([
                'status' => 1,
                'mulai_dikerjakan' => $now,
                'last_activity' => $now,
                'session' => DB::raw('session + 1'),
            ]);

            return redirect()->route('peserta.ujian.soalSummary', $getDataUjian->id);
        } elseif ($getDataUjian->status == 1) {
            return redirect()->route('peserta.ujian.soalSummary', $getDataUjian->id);
        } else if ($getDataUjian->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }
    }

    public function viewSoal($idUjianPeserta)
    {
        $idUser = Auth::user();
        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('selesai_dikerjakan', 'status', 'ujian_id', 'user_id')
            ->first();
        $llm = Ujian::where('id', $getDetilUjianPeserta->ujian_id)->get('llm')->first();

        if ($getDetilUjianPeserta->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }

        $opsiAL = Ujian::where('id', $getDetilUjianPeserta->ujian_id)
            ->pluck('adaptive_learning')
            ->first();

        $materialIds = UjianSoal::where('ujian_soal.ujian_id', $getDetilUjianPeserta->ujian_id)->pluck('id_material');
        $claimsQuery = Claims::whereIn('id_material', $materialIds)
            ->whereRaw('claims.id = (SELECT MIN(c2.id) FROM claims c2 WHERE c2.id_latihan = claims.id_latihan AND c2.deleted_at IS NULL)')
            ->whereNull('deleted_at');

        if ((string) $opsiAL !== '1') {
            $claimsQuery->where(function ($query) {
                $query->whereNull('format_type')
                    ->orWhere('format_type', 'default');
            });
        }

        $claimsData = $claimsQuery
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->get();
        $bacaansData = Bacaan::whereIn('id_material', $materialIds)->get();

        $idLatihanList = $claimsData->pluck('id_latihan')->toArray();

        $groundData = DB::table('grounds')
            ->whereIn('id_latihan', $idLatihanList)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('is_correct', 'desc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $warrantData = DB::table('warrants')
            ->whereIn('id_latihan', $idLatihanList)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('is_correct', 'desc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $feedbackData = DB::table('feedback')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereNull('deleted_at')
            ->get();

        $feedbackDataByLatihan = $feedbackData->groupBy('id_latihan');

        // Get all claims (including variants for ideal format)
        $allClaimsData = Claims::whereIn('id_latihan', $idLatihanList)
            ->where('id_lesson', 0)
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('id_latihan');

        $mergedData = $claimsData->map(function ($claim) use ($groundData, $warrantData, $feedbackDataByLatihan, $bacaansData, $allClaimsData) {
            $feedbackForLatihan = $feedbackDataByLatihan->get($claim->id_latihan, collect());
            $bacaan = $bacaansData->where('id_latihan', $claim->id_latihan)->first();
            $formatType = $claim->format_type ?? 'default';

            $groundsFiltered = $groundData->where('id_latihan', $claim->id_latihan);
            $warrantsFiltered = $warrantData->where('id_latihan', $claim->id_latihan);

            // Get claim variants for ideal format
            $claimVariants = [];
            if ($formatType === 'ideal') {
                $claimVariants = $allClaimsData->get($claim->id_latihan, collect())
                    ->map(function ($claimVariant) {
                        return [
                            'id' => $claimVariant->id,
                            'claim' => $claimVariant->claim,
                            'is_correct' => $claimVariant->is_correct ?? 0,
                            'feedback' => $claimVariant->feedback ?? '',
                        ];
                    })
                    ->toArray();

                // Backward compatibility: old ideal data may not have argument rows yet
                if (empty($claimVariants)) {
                    $claimVariants[] = [
                        'id' => $claim->id,
                        'claim' => $claim->claim,
                        'is_correct' => 1,
                        'feedback' => 'TRUE',
                    ];
                }
            }

            return [
                'claim_id' => $claim->id,
                'claim' => $claim->claim,
                'id_latihan' => $claim->id_latihan,
                'id_lesson' => $claim->id_lesson,
                'id_material' => $claim->id_material,
                'format_type' => $formatType,
                'soal_bacaan' => $bacaan ? $bacaan->soal_bacaan : null,
                'opsi' => [
                    'claims' => $claimVariants,
                    'grounds' => $groundsFiltered->values()
                        ->map(function ($ground, $index) use ($feedbackForLatihan) {
                            $ground = (array) $ground;
                            $ground['feed'] = $ground['feedback'] ?? ($feedbackForLatihan->pluck('ground_feed')->get($index));
                            return $ground;
                        }),
                    'warrants' => $warrantsFiltered->values()
                        ->map(function ($warrant, $index) use ($feedbackForLatihan) {
                            $warrant = (array) $warrant;
                            $warrant['feed'] = $warrant['feedback'] ?? ($feedbackForLatihan->pluck('warrant_feed')->get($index));
                            return $warrant;
                        }),
                ],
            ];
        });

        $ujian = Ujian::find($getDetilUjianPeserta->ujian_id);
        $data['cameraConfig'] = $this->getCameraConfig();
        $data['soals'] = $mergedData;
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idSiswa'] = $idUser->id;
        $data['opsiAL'] = $opsiAL;
        $data['llm'] = $llm;

        return view('page.peserta.ujian.view_soal', $data);
    }

    public function soalScratch($idUjianPeserta)
    {
        $idUser = Auth::user();
        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('selesai_dikerjakan', 'status', 'ujian_id', 'user_id')
            ->first();

        $llm = Ujian::where('id', $getDetilUjianPeserta->ujian_id)->get('llm')->first();

        if ($getDetilUjianPeserta->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }

        $materialIds = UjianSoal::where('ujian_soal.ujian_id', $getDetilUjianPeserta->ujian_id)->pluck('id_material');
        $claimsData = Claims::whereIn('id_material', $materialIds)
            ->whereRaw('claims.id = (SELECT MIN(c2.id) FROM claims c2 WHERE c2.id_latihan = claims.id_latihan AND c2.deleted_at IS NULL)')
            ->whereNull('deleted_at')
            ->orderByRaw("CASE WHEN format_type = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->get();
        $bacaansData = Bacaan::whereIn('id_material', $materialIds)->get();

        $idLatihanList = $claimsData->pluck('id_latihan')->toArray();

        $groundData = DB::table('grounds')
            ->whereIn('id_latihan', $idLatihanList)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('is_correct', 'desc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $warrantData = DB::table('warrants')
            ->whereIn('id_latihan', $idLatihanList)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('is_correct', 'desc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $feedbackData = DB::table('feedback')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereNull('deleted_at')
            ->get();

        $feedbackDataByLatihan = $feedbackData->groupBy('id_latihan');
        $mergedData = $claimsData->map(function ($claim) use ($groundData, $warrantData, $feedbackDataByLatihan, $bacaansData) {
            $feedbackForLatihan = $feedbackDataByLatihan->get($claim->id_latihan, collect());
            $bacaan = $bacaansData->where('id_latihan', $claim->id_latihan)->first();
            $formatType = $claim->format_type ?? 'default';

            // For default format: limit to 3, for normal & ideal: return all
            $groundsFiltered = $groundData->where('id_latihan', $claim->id_latihan);
            if ($formatType === 'default') {
                $groundsFiltered = $groundsFiltered->take(3);
            }

            $warrantsFiltered = $warrantData->where('id_latihan', $claim->id_latihan);
            if ($formatType === 'default') {
                $warrantsFiltered = $warrantsFiltered->take(3);
            }

            return [
                'claim_id' => $claim->id,
                'claim' => $claim->claim,
                'id_latihan' => $claim->id_latihan,
                'id_lesson' => $claim->id_lesson,
                'id_material' => $claim->id_material,
                'format_type' => $formatType,
                'soal_bacaan' => $bacaan ? $bacaan->soal_bacaan : null,
                'opsi' => [
                    'grounds' => $groundsFiltered->values()
                        ->map(function ($ground, $index) use ($feedbackForLatihan) {
                            $ground = (array) $ground;
                            $ground['feed'] = $feedbackForLatihan->pluck('ground_feed')->get($index);
                            return $ground;
                        }),
                    'warrants' => $warrantsFiltered->values()
                        ->map(function ($warrant, $index) use ($feedbackForLatihan) {
                            $warrant = (array) $warrant;
                            $warrant['feed'] = $feedbackForLatihan->pluck('warrant_feed')->get($index);
                            return $warrant;
                        }),
                ],
            ];
        });

        $ujian = Ujian::find($getDetilUjianPeserta->ujian_id);
        $data['cameraConfig'] = $this->getCameraConfig();
        $data['llm'] = $llm;
        $data['soals'] = $mergedData;
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idSiswa'] = $idUser->id;

        return view('page.peserta.ujian.view_soal_scratch', $data);
    }

    public function soalViatmap($idUjianPeserta)
    {
        $idUser = Auth::user();
        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('selesai_dikerjakan', 'status', 'ujian_id', 'user_id', 'session', 'id')
            ->first();

        $ujian = Ujian::find($getDetilUjianPeserta->ujian_id);
        $llm = Ujian::where('id', $ujian->id)->first(['llm', 'adaptive_chatbot']);

        if ($getDetilUjianPeserta->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }

        $opsiAL = Ujian::where('id', $getDetilUjianPeserta->ujian_id)
            ->pluck('adaptive_learning')
            ->first();

        $jumlahOpsi = $opsiAL == 1 ? 4 : 3;
        [$materialIds, $kategoriData, $activeFormats] = $this->getViatMapQuestionPlan($getDetilUjianPeserta, $ujian);
        $claimsData = $this->getViatMapClaims($materialIds, $activeFormats);
        $bacaansData = Bacaan::whereIn('id_material', $materialIds)->get();

        $idLatihanList = $claimsData->pluck('id_latihan')->toArray();

        $groundData = DB::table('grounds')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereNull('deleted_at')
            ->get();

        $warrantData = DB::table('warrants')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereNull('deleted_at')
            ->get();

        $feedbackData = DB::table('feedback')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereNull('deleted_at')
            ->get();

        $logJawabans = DB::table('log')
            ->whereIn('id_latihan', $idLatihanList)
            ->whereIn('id_material', $materialIds)
            ->where('email', $idUser->email)
            ->where('session', $getDetilUjianPeserta->session)
            ->orderBy('updated_at', 'desc')
            ->get();

        // ambil data kategori
        $kategoriData = KategoriPeserta::all()
            ->mapWithKeys(function ($item) {
                return [
                    $item->nama => [
                        'waktu' => (int) $item->waktu,
                        'step'  => (int) $item->step,
                        'poin'  => (int) $item->poin,
                    ]
                ];
            })
            ->toArray();

        $data['kategori'] = $kategoriData;

        $feedbackDataByLatihan = $feedbackData->groupBy('id_latihan');

        // Get all claims (including variants for ideal format)
        $allClaimsData = Claims::whereIn('id_latihan', $idLatihanList)
            ->where('id_lesson', 0)
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('id_latihan');

        $mergedData = $claimsData->map(function ($claim) use ($groundData, $warrantData, $feedbackDataByLatihan, $bacaansData, $logJawabans, $getDetilUjianPeserta, $jumlahOpsi, $allClaimsData) {
            $feedbackForLatihan = $feedbackDataByLatihan->get($claim->id_latihan, collect());
            $bacaan = $bacaansData->where('id_latihan', $claim->id_latihan)->first();
            $log = $logJawabans->where('id_latihan', $claim->id_latihan)->first();
            $formatType = $claim->format_type ?? 'default';

            $groundsFiltered = $groundData->where('id_latihan', $claim->id_latihan);
            $warrantsFiltered = $warrantData->where('id_latihan', $claim->id_latihan);

            // Get claim variants for ideal format
            $claimVariants = [];
            if ($formatType === 'ideal') {
                $claimVariants = $allClaimsData->get($claim->id_latihan, collect())
                    ->map(function ($claimVariant) {
                        return [
                            'id' => $claimVariant->id,
                            'claim' => $claimVariant->claim,
                            'is_correct' => $claimVariant->is_correct ?? 0,
                            'feedback' => $claimVariant->feedback ?? '',
                        ];
                    })
                    ->toArray();

                // Backward compatibility: old ideal data may not have argument rows yet
                if (empty($claimVariants)) {
                    $claimVariants[] = [
                        'id' => $claim->id,
                        'claim' => $claim->claim,
                        'is_correct' => 1,
                        'feedback' => 'TRUE',
                    ];
                }
            }

            return [
                'ujian_id' => $getDetilUjianPeserta->ujian_id,
                'ujian_peserta_id' => $getDetilUjianPeserta->id,
                'session' => $getDetilUjianPeserta->session,
                'claim_id' => $claim->id,
                'claim' => $claim->claim,
                'id_latihan' => $claim->id_latihan,
                'id_lesson' => $claim->id_lesson,
                'id_material' => $claim->id_material,
                'format_type' => $formatType,
                'soal_bacaan' => $bacaan ? $bacaan->soal_bacaan : null,
                'opsi' => [
                    'claims' => $claimVariants,
                    'grounds' => $groundsFiltered
                        ->values()
                        ->map(function ($ground, $index) use ($feedbackForLatihan) {
                            $ground = (array) $ground;
                            $ground['feed'] = $ground['feedback'] ?? ($feedbackForLatihan->pluck('ground_feed')->get($index));
                            return $ground;
                        }),
                    'warrants' => $warrantsFiltered
                        ->values()
                        ->map(function ($warrant, $index) use ($feedbackForLatihan) {
                            $warrant = (array) $warrant;
                            $warrant['feed'] = $warrant['feedback'] ?? ($feedbackForLatihan->pluck('warrant_feed')->get($index));
                            return $warrant;
                        }),
                ],
                'jawaban' => [
                    'ground' => $log ? $log->ground : null,
                    'warrant' => $log ? $log->warrant : null,
                    'confirm' => $log ? $log->confirm : null,
                ],
            ];
        });

        if ($ujian->battle_exam != null) {
            // Hitung waktu sisa
            $waktu_sekarang = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
            $waktu_harus_selesai = Carbon::parse($getDetilUjianPeserta->selesai_dikerjakan);
            $diff = $waktu_harus_selesai->diff($waktu_sekarang);

            if ($diff->invert < 1) {
                $data['sisaWaktu'] = 0;
            } else {
                $data['sisaWaktu'] = (($diff->h * 60 * 60) + ($diff->i * 60) + $diff->s);
            }
        }

        $data['cameraConfig'] = $this->getCameraConfig();
        $data['soals'] = $mergedData;
        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idSiswa'] = $idUser->id;
        // kirim data kategori
        $data['kategori'] = $kategoriData;
        // kirim data adaptive
        $data['opsiAL'] = $opsiAL;
        $data['llm'] = $llm;

        return view('page.peserta.ujian.view_soal_viat_map', $data);
    }

    public function soalSummary($idUjianPeserta)
    {
        $idUser = Auth::user();

        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('selesai_dikerjakan', 'mulai_dikerjakan', 'last_activity', 'status', 'ujian_id', 'user_id', 'session', 'id')->first();

        if (!$getDetilUjianPeserta) {
            return redirect()->route('peserta.ujian.index')
                ->with('error', 'Data ujian peserta tidak ditemukan.');
        }

        $isAttempted = (
            $getDetilUjianPeserta->status == 0 &&
            $getDetilUjianPeserta->last_activity != null
        );

        if ($getDetilUjianPeserta->status == 2) {
            return redirect()->route('peserta.ujian.index');
        }

        $materialIds = UjianSoal::where('ujian_soal.ujian_id', $getDetilUjianPeserta->ujian_id)
            ->pluck('id_material');

        // 1) claim pertama
        $claim = Claims::whereIn('id_material', $materialIds)
            ->whereNull('deleted_at')
            ->orderBy('id_latihan', 'asc')
            ->first();

        if (!$claim) {
            return redirect()->route('peserta.ujian.index')
                ->with('error', 'Claim tidak ditemukan.');
        }

        // 2) bacaan pertama untuk material claim itu
        $bacaan = Bacaan::where('id_material', $claim->id_material)
            ->whereNull('deleted_at')
            ->orderBy('id_bacaan', 'asc')
            ->first();

        if (!$bacaan) {
            return redirect()->route('peserta.ujian.index')
                ->with('error', 'Bacaan tidak ditemukan.');
        }

        $existingSummary = LogSummary::where('user_id', $getDetilUjianPeserta->user_id)
            ->where('id_ujian', $getDetilUjianPeserta->ujian_id)
            ->where('session', $getDetilUjianPeserta->session)
            ->where('type_ujian', 'scratch3')
            ->latest('id')
            ->first();

        $ujian = Ujian::find($getDetilUjianPeserta->ujian_id);
        $llm = Ujian::where('id', $ujian->id)->get('llm')->first();
        $data['cameraConfig'] = $this->getCameraConfig();
        $data['isAttempted'] = $isAttempted;
        $data['existingSummary'] = $existingSummary;
        $data['llm'] = $llm;
        $data['soal'] = [
            'claim_id' => $claim->id,
            'id_bacaan' => $bacaan->id_bacaan,
            'soal_bacaan' => $bacaan->soal_bacaan,
        ];

        $data['idUjianPeserta'] = $idUjianPeserta;
        $data['idSiswa'] = $idUser->id;

        return view('page.peserta.ujian.view_soal_summary', $data);
    }

    public function saveLog()
    {
        $idUser = Auth::user();
        $email = $idUser->email;
        $nama = $idUser->nama;

        $id_latihan = request('idSoal');
        $idUjianPeserta = request('idUjianPeserta');
        $action = (string) request('action', '');
        $action_type = request('action_type');
        $confirmed = request('confirmed');
        $isConfirm = request('is_confirm');
        $session = UjianPeserta::where('id', $idUjianPeserta)->value('session');

        $draggableId = (string) request('draggableId', '');
        $droppableId = (string) request('droppableId', '');
        $explanation = request('explanation');

        $groundAnswer = request('groundAnswer') !== null ? request('groundAnswer') : 'null';
        $warrantAnswer = request('warrantAnswer') !== null ? request('warrantAnswer') : 'null';
        $answer = request('answer');
        $positionGround = request('position_ground');
        $positionWarrant = request('position_warrant');

        $warrant = null;
        $ground = null;
        $claim = null;
        $bacaan_war = null;
        $bacaan_gnd = null;
        $war_conf = null;
        $gnd_conf = null;
        $isGroundZone = strpos($droppableId, 'ground') !== false;
        $isWarrantZone = strpos($droppableId, 'warrant') !== false;
        $isClaimZone = strpos($droppableId, 'claim') !== false;

        if ($isWarrantZone) {
            $warrant = $draggableId;
            if (is_string($explanation) && $explanation !== '') {
                $bacaan_war = $explanation;
            }
            if ($confirmed == "true" || $confirmed == "false") {
                $war_conf = $confirmed;
            }
        } elseif ($isGroundZone) {
            $ground = $draggableId;
            if (is_string($explanation) && $explanation !== '') {
                $bacaan_gnd = $explanation;
            }
            if ($confirmed == "true" || $confirmed == "false") {
                $gnd_conf = $confirmed;
            }
        } elseif ($isClaimZone) {
            $claim = $draggableId;
        }

        $soal = Claims::where('id_latihan', $id_latihan)
            ->where('id_lesson', '>', 0)
            ->first();

        if (!$soal) {
            return response()->json(['success' => false, 'message' => 'Soal tidak ditemukan'], 404);
        }

        $id_lesson = $soal->id_lesson;
        $id_material = $soal->id_material;
        $nama_lesson = optional($soal->lesson)->name_lesson;
        $timeString = request('timer');

        $timeParts = explode(':', $timeString);
        if (count($timeParts) == 3) {
            $hours = intval($timeParts[0]);
            $minutes = intval($timeParts[1]);
            $seconds = intval($timeParts[2]);
            $time = $hours * 3600 + $minutes * 60 + $seconds;
        } elseif (count($timeParts) == 1) {
            $time = intval($timeParts[0]);
        } else {
            $time = 0;
        }

        if (strpos($action, 'confirm') !== false) {
            $explanation = request()->get('explanation', []);  // assuming 'explanation' is part of the request

            // Set bacaan_war and bacaan_gnd based on the explanation array
            $bacaan_war = isset($explanation[1]) ? $explanation[1] : 'null';
            $bacaan_gnd = isset($explanation[0]) ? $explanation[0] : 'null';
            $checkLog = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->where('ground', $groundAnswer)
                ->where('warrant', $warrantAnswer)
                ->latest()
                ->first();

            $latestClaimLog = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->whereNotNull('claim')
                ->latest()
                ->first();

            if ($confirmed !== null && $checkLog) {
                $checkLog->confirm = $confirmed;
            }

            $latestGroundLog = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->where('ground', $groundAnswer)
                ->latest()
                ->first();

            $latestWarrantLog = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->where('warrant', $warrantAnswer)
                ->latest()
                ->first();

            // $checkLog->time = $time;
            // $checkLog->updated_at = Carbon::now()->setTimezone('Asia/Jakarta');
            // $checkLog->save();
            $newLog = new Log();
            $newLog->action_type = $action_type;
            $newLog->email = $email;
            $newLog->nama = $nama;
            $newLog->id_lesson = $id_lesson;
            $newLog->id_material = $id_material;
            $newLog->nama_lesson = $nama_lesson;
            $newLog->id_latihan = $id_latihan;
            $newLog->session = $session;
            $newLog->warrant = $warrant !== null ? $warrant : (($checkLog && isset($checkLog->warrant)) ? $checkLog->warrant : ($warrantAnswer ?: 'null'));
            $newLog->ground = $ground !== null ? $ground : (($checkLog && isset($checkLog->ground)) ? $checkLog->ground : ($groundAnswer ?: 'null'));
            $newLog->claim = $claim !== null
                ? $claim
                : (($checkLog && isset($checkLog->claim) && $checkLog->claim !== 'null')
                    ? $checkLog->claim
                    : (($latestClaimLog && isset($latestClaimLog->claim) && $latestClaimLog->claim !== 'null')
                        ? $latestClaimLog->claim
                        : 'null'));
            $newLog->war_conf = $war_conf !== null
                ? $war_conf
                : (($checkLog && isset($checkLog->war_conf) && $checkLog->war_conf !== 'null')
                    ? $checkLog->war_conf
                    : (($latestWarrantLog && isset($latestWarrantLog->war_conf) && $latestWarrantLog->war_conf !== 'null')
                        ? $latestWarrantLog->war_conf
                        : 'null'));
            $newLog->gnd_conf = $gnd_conf !== null
                ? $gnd_conf
                : (($checkLog && isset($checkLog->gnd_conf) && $checkLog->gnd_conf !== 'null')
                    ? $checkLog->gnd_conf
                    : (($latestGroundLog && isset($latestGroundLog->gnd_conf) && $latestGroundLog->gnd_conf !== 'null')
                        ? $latestGroundLog->gnd_conf
                        : 'null'));
            $newLog->bacaan_war = $bacaan_war !== null
                ? $bacaan_war
                : (($checkLog && isset($checkLog->bacaan_war) && $checkLog->bacaan_war !== 'null')
                    ? $checkLog->bacaan_war
                    : (($latestWarrantLog && isset($latestWarrantLog->bacaan_war) && $latestWarrantLog->bacaan_war !== 'null')
                        ? $latestWarrantLog->bacaan_war
                        : 'null'));
            $newLog->bacaan_gnd = $bacaan_gnd !== null
                ? $bacaan_gnd
                : (($checkLog && isset($checkLog->bacaan_gnd) && $checkLog->bacaan_gnd !== 'null')
                    ? $checkLog->bacaan_gnd
                    : (($latestGroundLog && isset($latestGroundLog->bacaan_gnd) && $latestGroundLog->bacaan_gnd !== 'null')
                        ? $latestGroundLog->bacaan_gnd
                        : 'null'));
            $newLog->position_answer_ground = $positionGround;
            $newLog->position_answer_warrant = $positionWarrant;
            $newLog->confirm = $confirmed !== null ? $confirmed : 'false';
            $newLog->is_confirm = $isConfirm;
            $newLog->time = $time;
            $newLog->created_date = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->created_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->updated_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->save();
        } elseif (strpos($action, 'remove') !== false) {
            $groundOrWarrant = $isGroundZone ? 'ground' : ($isWarrantZone ? 'warrant' : ($isClaimZone ? 'claim' : explode('_', $draggableId)[0]));

            if ($groundAnswer === 'null' && $warrantAnswer === 'null') {
                if ($groundOrWarrant === 'ground') {
                    $groundAnswer = $draggableId;
                } elseif ($groundOrWarrant === 'warrant') {
                    $warrantAnswer = $draggableId;
                }
            } else {
                $groundAnswer = $groundAnswer === 'null' ? $draggableId : $groundAnswer;
                $warrantAnswer = $warrantAnswer === 'null' ? $draggableId : $warrantAnswer;
            }

            $findLogBefore = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->where('ground', $groundAnswer)
                ->where('warrant', $warrantAnswer)
                ->latest()
                ->first();

            $newLog = new Log();
            $newLog->action_type = $action_type;
            $newLog->email = $email;
            $newLog->nama = $nama;
            $newLog->id_lesson = $id_lesson;
            $newLog->id_material = $id_material;
            $newLog->nama_lesson = $nama_lesson;
            $newLog->id_latihan = $id_latihan;
            $newLog->session = $session;
            $newLog->warrant = $groundOrWarrant !== 'warrant' ? (($findLogBefore && isset($findLogBefore->warrant)) ? $findLogBefore->warrant : ($warrantAnswer ?: 'null')) : 'null';
            $newLog->ground = $groundOrWarrant !== 'ground' ? (($findLogBefore && isset($findLogBefore->ground)) ? $findLogBefore->ground : ($groundAnswer ?: 'null')) : 'null';
            $newLog->claim = $groundOrWarrant !== 'claim' ? (($findLogBefore && isset($findLogBefore->claim)) ? $findLogBefore->claim : 'null') : 'null';
            $newLog->war_conf = $groundOrWarrant !== 'warrant' ? (($findLogBefore && isset($findLogBefore->war_conf)) ? $findLogBefore->war_conf : 'null') : 'null';
            $newLog->gnd_conf = $groundOrWarrant !== 'ground' ? (($findLogBefore && isset($findLogBefore->gnd_conf)) ? $findLogBefore->gnd_conf : 'null') : 'null';
            $newLog->bacaan_war = $groundOrWarrant !== 'warrant' ? (($findLogBefore && isset($findLogBefore->bacaan_war)) ? $findLogBefore->bacaan_war : 'null') : 'null';
            $newLog->bacaan_gnd = $groundOrWarrant !== 'ground' ? (($findLogBefore && isset($findLogBefore->bacaan_gnd)) ? $findLogBefore->bacaan_gnd : 'null') : 'null';
            $newLog->position_answer_ground = $positionGround;
            $newLog->position_answer_warrant = $positionWarrant;
            $newLog->confirm = $answer !== null ? $answer : 'false';
            $newLog->is_confirm = $isConfirm;
            $newLog->time = $time;
            $newLog->created_date = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->created_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->updated_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->save();
        } elseif (strpos($action, 'ground or warrant') === false && strpos($action, 'confirm') === false) {
            $checkLog = Log::where('email', $email)
                ->where('id_material', $id_material)
                ->where('id_lesson', $id_lesson)
                ->where('id_latihan', $id_latihan)
                ->where('session', $session)
                ->where('ground', $groundAnswer)
                ->where('warrant', $warrantAnswer)
                ->latest()
                ->first();

            if (!$checkLog) {
                $checkLog = new Log();
                $checkLog->action_type = $action_type;
                $checkLog->email = $email;
                $checkLog->nama = $nama;
                $checkLog->id_lesson = $id_lesson;
                $checkLog->id_material = $id_material;
                $checkLog->nama_lesson = $nama_lesson;
                $checkLog->id_latihan = $id_latihan;
                $checkLog->session = $session;
                $checkLog->ground = $groundAnswer ?: 'null';
                $checkLog->warrant = $warrantAnswer ?: 'null';
                $checkLog->claim = $claim ?: 'null';
                $checkLog->created_date = Carbon::now()->setTimezone('Asia/Jakarta');
                $checkLog->created_at = Carbon::now()->setTimezone('Asia/Jakarta');
            }

            if ($claim !== null) {
                $checkLog->claim = $claim;
            }

            if ($bacaan_gnd !== null) {
                $checkLog->bacaan_gnd = $bacaan_gnd;
            }

            if ($gnd_conf !== null) {
                $checkLog->gnd_conf = $gnd_conf;
            }

            if ($bacaan_war !== null) {
                $checkLog->bacaan_war = $bacaan_war;
            }

            if ($war_conf !== null) {
                $checkLog->war_conf = $war_conf;
            }

            $checkLog->time = $time;
            if ($action_type !== null) {
                $checkLog->action_type = $action_type;
            }
            $checkLog->updated_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $checkLog->save();
        } else {
            if ($groundAnswer != 'null' && $warrantAnswer != 'null') {
                $findLogBefore = Log::where('email', $email)
                    ->where('id_material', $id_material)
                    ->where('id_lesson', $id_lesson)
                    ->where('id_latihan', $id_latihan)
                    ->where('session', $session)
                    ->where('ground', $groundAnswer)
                    ->orwhere('warrant', $warrantAnswer)
                    ->latest()
                    ->first();
            }

            $newLog = new Log();
            $newLog->action_type = $action_type;
            $newLog->email = $email;
            $newLog->nama = $nama;
            $newLog->id_lesson = $id_lesson;
            $newLog->id_material = $id_material;
            $newLog->nama_lesson = $nama_lesson;
            $newLog->id_latihan = $id_latihan;
            $newLog->session = $session;
            $newLog->warrant = $warrant !== null ? $warrant : (isset($findLogBefore) ? $findLogBefore->warrant : 'null');
            $newLog->ground = $ground !== null ? $ground : (isset($findLogBefore) ? $findLogBefore->ground : 'null');
            $newLog->claim = $claim !== null ? $claim : (isset($findLogBefore) ? $findLogBefore->claim : 'null');
            $newLog->war_conf = $war_conf !== null ? $war_conf : (isset($findLogBefore) ? $findLogBefore->war_conf : 'null');
            $newLog->gnd_conf = $gnd_conf !== null ? $gnd_conf : (isset($findLogBefore) ? $findLogBefore->gnd_conf : 'null');
            $newLog->bacaan_war = $bacaan_war !== null ? $bacaan_war : 'null';
            $newLog->bacaan_gnd = $bacaan_gnd !== null ? $bacaan_gnd : 'null';
            $newLog->position_answer_ground = $positionGround;
            $newLog->position_answer_warrant = $positionWarrant;
            $newLog->confirm = $answer !== null ? $answer : 'false';
            $newLog->is_confirm = $isConfirm;
            $newLog->time = $time;
            $newLog->created_date = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->created_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->updated_at = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->save();
        }

        return response()->json(['success' => true]);
    }

    public function saveLogScratch()
    {
        $idUser = Auth::user();
        $idUjianPeserta = request('idUjianPeserta');
        $ujianPeserta = UjianPeserta::findOrFail($idUjianPeserta);
        $ujian_id = $ujianPeserta->ujian_id;

        $id_claims = request('idSoal');
        $noSoal = request('noSoal');
        $scratch = request('scratch');
        $answer = request('answer');
        $toulmin = request('toulmin');
        $timeString = request('timer');

        $timeParts = explode(':', $timeString);
        if (count($timeParts) == 3) {
            $hours = intval($timeParts[0]);
            $minutes = intval($timeParts[1]);
            $seconds = intval($timeParts[2]);
            $time = $hours * 3600 + $minutes * 60 + $seconds;
        } elseif (count($timeParts) == 1) {
            $time = intval($timeParts[0]);
        } else {
            $time = 0;
        }

        if ($scratch) {
            $ujian = UjianSoal::where('ujian_id', $ujian_id)->first();

            $newLog = new LogScratch();
            $newLog->user_id = $idUser->id;
            $newLog->id_ujian = $ujian_id;
            $newLog->id_material = $ujian->id_material;
            $newLog->id_claims = $noSoal;
            $newLog->id_latihan = $noSoal;
            $newLog->type_ujian = $ujianPeserta->type_ujian;
            $newLog->answer = $answer;
            $newLog->toulmin = $toulmin;
            $newLog->time = $time;
            $newLog->start_time = $ujianPeserta->mulai_dikerjakan;
            // $newLog->end_time = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->save();
        } else {
            $claim = Claims::findOrFail($id_claims);

            $newLog = new LogScratch();
            $newLog->user_id = $idUser->id;
            $newLog->id_ujian = $ujian_id;
            $newLog->id_material = $claim->id_material;
            $newLog->id_claims = $id_claims;
            $newLog->id_latihan = $claim->id_latihan;
            $newLog->type_ujian = $ujianPeserta->type_ujian;
            $newLog->answer = $answer;
            $newLog->toulmin = $toulmin;
            $newLog->time = $time;
            $newLog->start_time = $ujianPeserta->mulai_dikerjakan;
            // $newLog->end_time = Carbon::now()->setTimezone('Asia/Jakarta');
            $newLog->save();
        }

        return response()->json(['success' => true]);
    }

    public function saveLogSummary()
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idSoal         = request('idSoal');
        $idBacaan       = request('idBacaan');
        $summary        = request('summary');
        $timer          = request('timer', 0);

        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('user_id', 'ujian_id', 'mulai_dikerjakan')
            ->first();

        if (!$getDetilUjianPeserta) {
            return response()->json(['success' => false, 'message' => 'Ujian peserta tidak ditemukan'], 404);
        }

        $session = UjianPeserta::where('id', $idUjianPeserta)->value('session');

        $claim = Claims::where('id', $idSoal)->first();
        if (!$claim) {
            return response()->json(['success' => false, 'message' => 'Claim tidak ditemukan'], 404);
        }

        $time = 0;
        if (is_string($timer)) {
            $parts = explode(':', $timer);
            if (count($parts) === 3) {
                $time = ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2];
            }
        }

        if (!$summary || trim($summary) === '') {
            return response()->json(['success' => false, 'message' => 'Summary kosong'], 422);
        }

        LogSummary::create([
            'user_id' => $getDetilUjianPeserta->user_id,
            'id_ujian' => $getDetilUjianPeserta->ujian_id,
            'session' => $session,
            'id_material' => $claim->id_material,
            'id_bacaan' => $idBacaan,
            'type_ujian' => 'scratch3',
            'answer' => $summary,
            'time' => $time,
            'start_time' => $getDetilUjianPeserta->mulai_dikerjakan,
            'toulmin' => 'summary',
        ]);

        return response()->json(['success' => true, 'message' => 'Log summary saved']);
    }

    private function parseTimerToSeconds($timer): int
    {
        if (is_numeric($timer)) {
            return (int) $timer;
        }

        if (!is_string($timer) || trim($timer) === '') {
            return 0;
        }

        $parts = explode(':', $timer);

        if (count($parts) === 3) {
            return ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2];
        }

        if (count($parts) === 1) {
            return (int)$parts[0];
        }

        return 0;
    }

    private function getUjianPesertaDetail($idUjianPeserta)
    {
        return UjianPeserta::whereId($idUjianPeserta)
            ->select('id', 'user_id', 'ujian_id', 'session', 'mulai_dikerjakan', 'type_ujian')
            ->first();
    }

    public function saveLogExpression(HttpRequest $request)
    {
        $idUjianPeserta = $request->input('idUjianPeserta');
        $expression     = $request->input('expression');
        $confidence     = $request->input('confidence');
        $timer          = $request->input('timer', 0);
        $argumen        = $request->input('argumen');

        $ujianPeserta = $this->getUjianPesertaDetail($idUjianPeserta);

        if (!$ujianPeserta) {
            return response()->json([
                'success' => false,
                'message' => 'Ujian peserta tidak ditemukan'
            ], 404);
        }

        if (!$expression || $confidence === null || $confidence === '') {
            return response()->json([
                'success' => false,
                'message' => 'Data expression tidak lengkap'
            ], 422);
        }

        $typeRaw = $ujianPeserta->type_ujian;

        if ($typeRaw === 'viat_map') {
            $type = 'ViatMap';
        } elseif ($typeRaw === 'scratch') {
            $type = 'Scratch1';
        } elseif ($typeRaw === 'scratch1') {
            $type = 'Scratch2';
        } elseif ($typeRaw === 'scratch3') {
            $type = 'Summary';   
        } else {
            $type = Str::of($typeRaw)->camel()->ucfirst();
        }

        $logExpression = LogExpression::create([
            'user_id'          => $ujianPeserta->user_id,
            'ujian_id'         => $ujianPeserta->ujian_id,
            'ujian_peserta_id' => $ujianPeserta->id,
            'session'          => $ujianPeserta->session,
            'argumen'          => $argumen,
            'expression'       => $expression,
            'confidence'       => (float) $confidence,
            'time'             => $this->parseTimerToSeconds($timer),
            'image_url'        => null,
        ]);

        $cameraConfig = CameraConfig::first();
        $shouldSaveImage = $cameraConfig ? (bool) $cameraConfig->save_expression_image : true;
        
        if ($shouldSaveImage && $request->hasFile('image')) {
            $tempPath = $request->file('image')->store('tmp/expression-images');
            $parts = preg_split('/\s+/', trim($ujianPeserta->user->nama));
            $nama = Str::slug($parts[0], '_');

            if (count($parts) > 1) {
                $nama .= '_' . strtolower(substr(end($parts), 0, 1));
            }

            UploadExpressionImageToDrive::dispatch(
                \App\Models\LogExpression::class,
                $logExpression->id,
                $tempPath,
                strtolower($expression),
                $nama,
                $type,
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Log expression saved'
        ]);
    }

    public function saveSatu()
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idSoal = request('idSoal');
        $jawaban = request('jawaban');
        $scratch = request('scratch');

        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)->select('user_id', 'ujian_id')->first();
        $session = UjianPeserta::where('id', $idUjianPeserta)->value('session');
        $claims = Claims::where('id', $idSoal)->first();
        $idMaterial = $scratch ? 0 : $claims->id_material; // Tentukan id_material berdasarkan scratch

        $savedJawaban = [];
        $getJawaban = UjianPesertaJawaban::where('ujian_user_id', $getDetilUjianPeserta->user_id)
            ->where('claims_id', $idSoal)
            ->where('id_material', $idMaterial)
            ->where('session', $session)
            ->first();

        // Mengatur fungsi untuk menyimpan jawaban
        foreach ($jawaban as $item) {
            $answer = $scratch ? $item['answer'] : $item['jawaban_peserta'];
            $posisi = $scratch ? $item['posisi'] : $item['jenis'];

            // Cek apakah jawaban sudah ada
            $satuJawaban = $getJawaban !== null ? UjianPesertaJawaban::where('ujian_user_id', $getDetilUjianPeserta->user_id)
                ->where('id_ujian_peserta', $idUjianPeserta)
                ->where('claims_id', $idSoal)
                ->where('toulmin', $posisi)
                ->where('id_material', $idMaterial)
                ->where('session', $session)
                ->first() : null;

            if ($satuJawaban !== null) {
                $satuJawaban->id_soal_opsi_jawaban = $answer;
                $satuJawaban->save();
            } else {
                $newJawaban = new UjianPesertaJawaban();
                $newJawaban->id_ujian_peserta = $idUjianPeserta;
                $newJawaban->ujian_user_id = $getDetilUjianPeserta->user_id;
                $newJawaban->claims_id = $idSoal;
                $newJawaban->id_material = $idMaterial;
                $newJawaban->id_soal_opsi_jawaban = $answer;
                $newJawaban->toulmin = $posisi;
                $newJawaban->nilai = 0;
                $newJawaban->save();

                $satuJawaban = $newJawaban;
            }

            $savedJawaban[] = [
                'idJawaban' => $satuJawaban->id,
                'idSoal' => $satuJawaban->claims_id,
                'idSiswa' => $satuJawaban->ujian_user_id,
                'answer' => $satuJawaban->id_soal_opsi_jawaban,
                'posisi' => $satuJawaban->toulmin
            ];
        }

        return response()->json(['success' => true, 'data' => $savedJawaban]);
    }

    public function saveViatMap()
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idSoal = request('idSoal');
        $jawaban = request('jawaban', []);
        if (!is_array($jawaban)) {
            $jawaban = [];
        }

        $claims = Claims::where('id', $idSoal)->first();
        if (!$claims) {
            $claims = Claims::where('id_latihan', $idSoal)
                ->where('id_lesson', '>', 0)
                ->first();
        }

        if (!$claims) {
            return response()->json(['success' => false, 'message' => 'Soal tidak ditemukan'], 404);
        }

        $claimsId = $claims->id;
        $latihanId = $claims->id_latihan;
        $idMaterial = $claims->id_material;
        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)->select('user_id')->first();
        if (!$getDetilUjianPeserta) {
            return response()->json(['success' => false, 'message' => 'Data ujian peserta tidak ditemukan'], 404);
        }
        $session = UjianPeserta::where('id', $idUjianPeserta)->value('session');
        $getJawaban = UjianPesertaJawaban::where('ujian_user_id', $getDetilUjianPeserta->user_id)
            ->where('claims_id', $claimsId)
            ->where('id_material', $idMaterial)
            ->where('session', $session)
            ->get();

        $hasil_kategori = is_array(request('hasil_kategori')) ? request('hasil_kategori')[0] : request('hasil_kategori');
        $poin_kategori = is_array(request('hasil_poin')) ? (int) request('hasil_poin')[0] : (int) request('hasil_poin');

        // dd($hasil_kategori, $poin_kategori);

        // kategori

        $idUjianPeserta = request('idUjianPeserta');
        $idSoal = $latihanId;

        // Ambil data dari tabel ujian_peserta berdasarkan idUjianPeserta
        $ujianPeserta = DB::table('ujian_peserta')
            ->where('id', $idUjianPeserta)
            ->select('ujian_id', 'session', 'user_id')
            ->first(); // Ambil 1 data saja
        if (!$ujianPeserta) {
            return response()->json(['success' => false, 'message' => 'Ujian peserta tidak ditemukan'], 404);
        }

        // Ambil data dari tabel soal berdasarkan idSoal
        $soal = DB::table('claims')
            ->where('id_latihan', $idSoal)
            ->select('id_material', 'id_lesson', 'id_latihan')
            ->first(); // Ambil 1 data saja
        if (!$soal) {
            return response()->json(['success' => false, 'message' => 'Soal tidak ditemukan'], 404);
        }

        // Ambil email user berdasarkan user_id dari ujian_peserta
        $email = DB::table('users')
            ->where('id', $ujianPeserta->user_id)
            ->select('email')
            ->first();
        if (!$email) {
            return response()->json(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        // steps
        $steps = DB::table('log')
            ->where('email', $email->email)
            ->where('id_lesson', $soal->id_lesson)
            ->where('id_material', $soal->id_material)
            ->where('id_latihan', $soal->id_latihan)
            ->where('session', $ujianPeserta->session)
            ->where('is_confirm', 0)
            ->count();

        // dd($steps);

        // is_confirm
        $is_confirm = DB::table('log')
            ->where('email', $email->email)
            ->where('id_lesson', $soal->id_lesson)
            ->where('id_material', $soal->id_material)
            ->where('session', $ujianPeserta->session)
            ->where('id_latihan', $soal->id_latihan)
            ->where('is_confirm', 1)
            ->count();

        $liveSteps = request('steps');
        if (is_numeric($liveSteps)) {
            $steps = (int) $liveSteps;
        }

        // dd($is_confirm);

        // time
        $logData = DB::table('log')
            ->where('email', $email->email)
            ->where('id_lesson', $soal->id_lesson)
            ->where('id_material', $soal->id_material)
            ->where('session', $ujianPeserta->session)
            ->where('id_latihan', $soal->id_latihan)
            ->orderBy('id') // Urutkan agar time sesuai urutan aksi
            ->get();

        $totalTime = 0;
        $lastTime = null;

        foreach ($logData as $index => $log) {
            if (!is_null($lastTime) && $log->time < $lastTime) {
                // Waktu turun â†’ refresh terjadi â†’ simpan waktu sebelum refresh
                $totalTime += $logData[$index - 1]->time;
            }
            $lastTime = $log->time;
        }

        // Tambahkan waktu terakhir
        if (count($logData) > 0) {
            $totalTime += $logData->last()->time;
        }

        // tadi dd di sini
        // dd($steps, $totalTime);

        //  Ambil data kategori peserta
        $ambil_kategori_pesertas = KategoriPeserta::all();
        $kategoriAssoc = $ambil_kategori_pesertas->mapWithKeys(function ($item) {
            return [
                $item->nama => [ // Gunakan nama kategori sebagai key
                    'id' => $item->id,
                    'step' => $item->step,
                    'waktu' => $item->waktu,
                    'poin' => $item->poin,
                ]
            ];
        })->toArray();

        // Pastikan semua kategori ada sebelum digunakan
        $kategoriKeys = ['Ideal', 'Normal', 'Gaming', 'Struggling'];
        foreach ($kategoriKeys as $key) {
            if (!isset($kategoriAssoc[$key])) {
                return response()->json(['error' => "Kategori '$key' tidak ditemukan"], 500);
            }
        }

        // Fungsi untuk menentukan poin siswa

        function tentukanPoin($steps, $totalTime, $kategoriAssoc, $is_confirm)
        {
            // Prioritas: Ideal -> Normal -> Gaming -> Struggling
            // Ideal & Normal: peserta memenuhi kategori bila BOTH step <= threshold AND time <= threshold
            if (($steps <= $kategoriAssoc['Ideal']['step']) && ($totalTime <= $kategoriAssoc['Ideal']['waktu'])) {
                return ['poin' => $kategoriAssoc['Ideal']['poin'], 'kategori' => 'Ideal'];
            }

            if (($steps >= $kategoriAssoc['Normal']['step']) && ($totalTime >= $kategoriAssoc['Normal']['waktu'])) {
                return ['poin' => $kategoriAssoc['Normal']['poin'], 'kategori' => 'Normal'];
            }

            if ($is_confirm >= 3 && ($steps >= $kategoriAssoc['Gaming']['step']) && ($totalTime <= $kategoriAssoc['Gaming']['waktu'])) {
                return ['poin' => $kategoriAssoc['Gaming']['poin'], 'kategori' => 'Gaming'];
            }

            if (($steps <= $kategoriAssoc['Struggling']['step']) && ($totalTime >= $kategoriAssoc['Struggling']['waktu'])) {
                return ['poin' => $kategoriAssoc['Struggling']['poin'], 'kategori' => 'Struggling'];
            }

            // Default fallback: Normal
            return ['poin' => $kategoriAssoc['Normal']['poin'], 'kategori' => 'Normal'];
        }

        if (
            $poin_kategori !== $kategoriAssoc['Gaming']['poin'] &&
            $poin_kategori !== $kategoriAssoc['Struggling']['poin']
        ) {
            // Tentukan ulang poin dan kategori berdasarkan data steps dan waktu
            // dd($steps, $totalTime);
            $hasil = tentukanPoin($steps, $totalTime, $kategoriAssoc, $is_confirm);
            $poin_kategori = $hasil['poin']; // update nilai poin_kategori
            // dd('Poin dari tentukanPoin(): ' . $poin_kategori);
            $hasil_kategori =  $hasil['kategori'];  // simpan info kategorinya jika perlu
            // dd($steps, $totalTime,  $hasil['kategori'],  $hasil['poin']);
            // dd($steps, $totalTime, $hasil_kategori, $poin_kategori);
        }


        $savedJawaban = [];

        if ($getJawaban->isNotEmpty()) {
            foreach ($jawaban as $item) {
                $answer = $item['answer'];
                $posisi = $item['posisi'];
                $idChoice = $item['choiceId'];

                $satuJawaban = UjianPesertaJawaban::where('ujian_user_id', $getDetilUjianPeserta->user_id)
                    ->where('id_ujian_peserta', $idUjianPeserta)
                    ->where('id_material', $idMaterial)
                    ->where('claims_id', $claimsId)
                    ->where('toulmin', $posisi)
                    ->where('session', $session)
                    ->first();

                if ($satuJawaban) {
                    $satuJawaban->id_soal_opsi_jawaban = $answer;
                    $satuJawaban->id_choice_jawaban = $idChoice;
                    $satuJawaban->nilai =  $poin_kategori;
                    $satuJawaban->session = $session;
                    $satuJawaban->save();
                } else {
                    $newJawaban = new UjianPesertaJawaban();
                    $newJawaban->id_ujian_peserta = $idUjianPeserta;
                    $newJawaban->ujian_user_id = $getDetilUjianPeserta->user_id;
                    $newJawaban->claims_id = $claimsId;
                    $newJawaban->id_material = $idMaterial;
                    $newJawaban->id_choice_jawaban = $idChoice;
                    $newJawaban->id_soal_opsi_jawaban = $answer;
                    $newJawaban->session = $session;
                    $newJawaban->toulmin = $posisi;
                    $newJawaban->nilai =  $poin_kategori;
                    $newJawaban->save();

                    $satuJawaban = $newJawaban;
                }

                $savedJawaban[] = [
                    'idJawaban' => $satuJawaban->id,
                    'idSiswa' => $satuJawaban->ujian_user_id,
                    'idSoal' => $satuJawaban->claims_id,
                    'idChoice' => $satuJawaban->id_choice_jawaban,
                    // 'answer' => $satuJawaban->id_soal_opsi_jawaban,
                    'posisi' => $satuJawaban->toulmin,

                ];
            }
        } else {
            foreach ($jawaban as $item) {
                $answer = $item['answer'];
                $posisi = $item['posisi'];
                $idChoice = $item['choiceId'];

                $newJawaban = new UjianPesertaJawaban();
                $newJawaban->id_ujian_peserta = $idUjianPeserta;
                $newJawaban->ujian_user_id = $getDetilUjianPeserta->user_id;
                $newJawaban->claims_id = $claimsId;
                $newJawaban->id_material = $idMaterial;
                $newJawaban->id_choice_jawaban = $idChoice;
                $newJawaban->id_soal_opsi_jawaban = $answer;
                $newJawaban->session = $session;
                $newJawaban->toulmin = $posisi;
                $newJawaban->nilai =  $poin_kategori;
                $newJawaban->save();

                $savedJawaban[] = [
                    'idJawaban' => $newJawaban->id,
                    'idSiswa' => $newJawaban->ujian_user_id,
                    'idSoal' => $newJawaban->claims_id,
                    'idChoice' => $newJawaban->id_choice_jawaban,
                    // 'answer' => $newJawaban->id_soal_opsi_jawaban,
                    'posisi' => $newJawaban->toulmin,
                    'session' => $newJawaban->session,
                ];
            }
        }

        return response()->json(['success' => true, 'data' => $savedJawaban]);
    }

    public function saveSummary()
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idSoal         = request('idSoal');
        $idBacaan       = request('idBacaan');
        $summary        = request('summary');
        $timer          = request('timer', 0);

        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)
            ->select('user_id', 'ujian_id', 'mulai_dikerjakan')
            ->first();

        if (!$getDetilUjianPeserta) {
            return response()->json(['success' => false, 'message' => 'Ujian peserta tidak ditemukan'], 404);
        }

        $session = UjianPeserta::where('id', $idUjianPeserta)->value('session');

        $claim = Claims::where('id', $idSoal)->first();
        if (!$claim) {
            return response()->json(['success' => false, 'message' => 'Claim tidak ditemukan'], 404);
        }

        $time = 0;
        if (is_string($timer)) {
            $parts = explode(':', $timer);
            if (count($parts) === 3) {
                $time = ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2];
            } elseif (count($parts) === 1) {
                $time = (int)$parts[0];
            }
        } elseif (is_numeric($timer)) {
            $time = (int)$timer;
        }

        /* 1) Simpan summary ke ujian_peserta_jawaban - toulmin = summary */
        $posisi = 'summary';

        $satuJawaban = UjianPesertaJawaban::where('ujian_user_id', $getDetilUjianPeserta->user_id)
            ->where('id_ujian_peserta', $idUjianPeserta)
            ->where('claims_id', $idSoal)
            ->where('toulmin', $posisi)
            ->where('id_material', $claim->id_material)
            ->where('session', $session)
            ->first();

        if ($satuJawaban !== null) {
            $satuJawaban->id_soal_opsi_jawaban = $summary;
            $satuJawaban->save();
        } else {
            $newJawaban = new UjianPesertaJawaban();
            $newJawaban->id_ujian_peserta = $idUjianPeserta;
            $newJawaban->ujian_user_id = $getDetilUjianPeserta->user_id;
            $newJawaban->claims_id = $idSoal;
            $newJawaban->id_material = $claim->id_material;
            $newJawaban->id_soal_opsi_jawaban = $summary;
            $newJawaban->toulmin = $posisi;
            $newJawaban->session = $session;
            $newJawaban->nilai = 0;
            $newJawaban->save();

            $satuJawaban = $newJawaban;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'idJawaban' => $satuJawaban->id,
                'idSoal'    => $satuJawaban->claims_id,
                'posisi'    => $satuJawaban->toulmin,
            ],
            'message' => 'Summary saved successfully'
        ]);
    }

    public function saveResult()
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idLesson = request('idLesson');

        $getDetilUjianPeserta = UjianPeserta::whereId($idUjianPeserta)->select('user_id', 'mulai_dikerjakan')->first();
        $getUser = User::where('id', $getDetilUjianPeserta->user_id)->first();
        $getLesson = Lesson::where('id', $idLesson)->first();

        $now = Carbon::now('Asia/Jakarta');
        $mulaiDikerjakan = Carbon::parse($getDetilUjianPeserta->mulai_dikerjakan, 'Asia/Jakarta');

        $getLog = Log::where('id_lesson', $getLesson->id)
            ->where('nama', 'LIKE', "%{$getUser->nama}%")
            ->whereBetween('created_date', [$mulaiDikerjakan->format('Y-m-d H:i:s'), $now->format('Y-m-d H:i:s')])
            ->get();
        $totalWaktu = $getLog->sum('time');
        $checkResult = Result::where('nama', 'LIKE', "%{$getUser->nama}%")
            ->where('lesson', 'LIKE', "%{$getLesson->name_lesson}%")
            ->whereDate('created_date', $now->format('Y-m-d'))
            ->get();

        $dataUpdated = false;

        foreach ($checkResult as $existingResult) {
            if ($existingResult->created_at->eq($now)) {
                $existingResult->waktu = $totalWaktu;
                $existingResult->save();
                $dataUpdated = true;
                break;
            }
        }

        if (!$dataUpdated) {
            $saveResult = new Result();
            $saveResult->nama = $getUser->nama;
            $saveResult->email = $getUser->email;
            $saveResult->kelas = $getUser->level;
            $saveResult->lesson = $getLesson->name_lesson;
            $saveResult->waktu = $totalWaktu;
            $saveResult->created_date = $now->format('Y-m-d');
            $saveResult->created_at = $now->toDateTimeString();
            $saveResult->save();
        }

        return response()->json(['success' => true, 'data' => $saveResult ?? $checkResult]);
    }

    public function selesai($idUjianPeserta)
    {
        $now = Carbon::now('Asia/Jakarta');

        // When the student chose "analysis" mode, the client passes ?analysis=true
        // so we can redirect to the waiting room after processing.
        $isAnalysis = request()->query('analysis') === 'true';

        $ujianPeserta = UjianPeserta::findOrFail($idUjianPeserta);
        $ujian = Ujian::findOrFail($ujianPeserta->ujian_id);

        if (
            $ujianPeserta->type_ujian === 'viat_map' &&
            $isAnalysis &&
            !$this->hasCompletedAllViatMapQuestions($ujianPeserta, $ujian)
        ) {
            return redirect()
                ->route('peserta.ujian.soalViatmap', $idUjianPeserta)
                ->with('warning', 'Masih ada soal yang belum dijawab. Selesaikan semua soal terlebih dahulu sebelum Finish & Reflect.');
        }

        $getNilai = DB::table(function ($query) use ($idUjianPeserta, $ujianPeserta) {
            $query->from('ujian_peserta_jawaban')
                ->selectRaw('MAX(nilai) as nilai')
                ->where('id_ujian_peserta', $idUjianPeserta)
                ->where('ujian_user_id', $ujianPeserta->user_id)
                ->groupBy('claims_id', 'session');
        }, 'sub')->sum('nilai');

        $ujianPeserta->update([
            'status' => 0,
            'selesai_dikerjakan_sebenarnya' => $now,
            'selesai_dikerjakan' => $now,
            'last_activity' => $now,
            'nilai' => $getNilai,
        ]);

        $this->storeAdaptiveResultSnapshot($ujianPeserta, $now);

        if (in_array($ujianPeserta->type_ujian, ['scratch', 'scratch1'])) {
            LogScratch::where('id_ujian', $ujianPeserta->ujian_id)
                ->where('user_id', $ujianPeserta->user_id)
                ->where('type_ujian', $ujianPeserta->type_ujian)
                ->where('start_time', $ujianPeserta->mulai_dikerjakan)
                ->update([
                    'end_time' => $ujianPeserta->selesai_dikerjakan
                ]);
            return redirect()->route('peserta.ujian.index')
                ->with('success', 'Scratch test completed successfully');
        } elseif ($ujianPeserta->type_ujian === 'viat_map') {
            $latestLogId = PracticeLog::where('id_ujian_peserta', $ujianPeserta->id)->max('id');
            PracticeLog::find($latestLogId)?->update([
                'session' => $ujianPeserta->session,
                'selesai_dikerjakan' => $now,
            ]);

            if (!$ujian->gamification) {
                if ($isAnalysis) {
                    session(['analysis_done_redirect' => route('peserta.ujian.index')]);
                    return redirect()->route('peserta.ujian.analysisViatMap', $idUjianPeserta);
                }
                return redirect()->route('peserta.ujian.index');
            }

            $userEmail = User::find($ujianPeserta->user_id)?->email;
            $materials = UjianSoal::where('ujian_id', $ujianPeserta->ujian_id)->pluck('id_material');

            $profile = Profile::firstOrCreate(
                ['user_id' => $ujianPeserta->user_id],
                ['level_id' => 1, 'avatar_id' => 1]
            );

            $pointRules = SetupPoint::select('type', 'operator', 'requirements_value', 'point')->get();
            $timeRules = $pointRules->where('type', 'times')->pluck('requirements_value')->unique();
            $stepRules = $pointRules->where('type', 'steps')->pluck('requirements_value')->unique();

            $statusBattle = false;

            foreach ($materials as $material) {
                $isBattle = $this->processMaterialAchievement(
                    $ujianPeserta,
                    $ujian,
                    $material,
                    $userEmail,
                    $profile,
                    $pointRules,
                    $timeRules,
                    $stepRules
                );

                if ($isBattle)
                    $statusBattle = true;
            }

            if ($statusBattle) {
                $ujianPeserta->update(['status' => 2]);
            }

            // Level-up check
            $this->checkLevelUp($profile);

            if ($isAnalysis) {
                session(['analysis_done_redirect' => route('peserta.exp-point.index')]);
                return redirect()->route('peserta.ujian.analysisViatMap', $idUjianPeserta);
            }
            return redirect()->route('peserta.exp-point.index');
        } elseif ($ujianPeserta->type_ujian === 'scratch3') {
            // $ujianPeserta->update(['status' => 2]);
            LogSummary::where('id_ujian', $ujianPeserta->ujian_id)
                ->where('user_id', $ujianPeserta->user_id)
                ->where('type_ujian', $ujianPeserta->type_ujian)
                ->where('start_time', $ujianPeserta->mulai_dikerjakan)
                ->update([
                    'end_time' => $ujianPeserta->selesai_dikerjakan
                ]);
            return redirect()->route('peserta.ujian.index')
                ->with('success', 'Summary test completed successfully.');
        }
    }

    private function hasCompletedAllViatMapQuestions(UjianPeserta $ujianPeserta, Ujian $ujian): bool
    {
        $materialIds = UjianSoal::where('ujian_id', $ujianPeserta->ujian_id)->pluck('id_material');
        if ($materialIds->isEmpty()) {
            return true;
        }

        $formats = [Claims::FORMAT_DEFAULT];
        if ((string) $ujian->adaptive_learning === '1') {
            [$materialIds, $kategoriAssoc, $activeFormats] = $this->getViatMapQuestionPlan($ujianPeserta, $ujian);
            $formats = $activeFormats;
        }

        return $this->hasCompletedViatMapQuestionsForFormats($ujianPeserta, $materialIds, $formats);
    }

    private function storeAdaptiveResultSnapshot(UjianPeserta $ujianPeserta, Carbon $now)
    {
        $session = (int) ($ujianPeserta->session ?? 0);

        $perClaimScore = UjianPesertaJawaban::where('id_ujian_peserta', $ujianPeserta->id)
            ->where('ujian_user_id', $ujianPeserta->user_id)
            ->where('session', $session)
            ->select('id_material', 'claims_id', DB::raw('MIN(nilai) as nilai_per_soal'))
            ->groupBy('id_material', 'claims_id')
            ->get();

        ResultAdaptive::where('id_ujian_peserta', $ujianPeserta->id)
            ->where('ujian_user_id', $ujianPeserta->user_id)
            ->where('session', $session)
            ->delete();

        if ($perClaimScore->isEmpty()) {
            return;
        }

        $insertData = $perClaimScore
            ->groupBy('id_material')
            ->map(function ($rows, $idMaterial) use ($ujianPeserta, $session, $now) {
                return [
                    'id_ujian_peserta' => $ujianPeserta->id,
                    'ujian_user_id' => $ujianPeserta->user_id,
                    'id_material' => (int) $idMaterial,
                    'session' => $session,
                    'nilai' => (int) round($rows->avg('nilai_per_soal')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })
            ->values()
            ->all();

        if (!empty($insertData)) {
            ResultAdaptive::insert($insertData);
        }
    }

    private function processMaterialAchievement($ujianPeserta, $ujian, $material, $userEmail, $profile, $pointRules, $timeRules, $stepRules)
    {
        $claims = Claims::where('id_material', $material)->get();
        $missions = Mission::where('material_id', $material)->get();
        $tasks = Task::where('material_id', $material)->get();

        $pointMax = round(60 / count($claims));
        $pointMin = round($pointMax / count($claims));
        $pointMid = round(($pointMax + $pointMin) / 2);

        $point = $xpPoint = $steps = $timeTotal = 0;

        $bestAchievement = AchievementMaterial::where([
            ['user_id', '=', $ujianPeserta->user_id],
            ['ujian_id', '=', $ujianPeserta->ujian_id],
            ['material_id', '=', $material],
        ])->get()->sortByDesc($ujian->battle_exam ? 'star' : 'xp_point')->first();

        $points = [];
        foreach ($claims as $claim) {
            $logs = Log::selectRaw('count(*) as steps, max(time) as times')
                ->where('email', $userEmail)
                ->where('id_material', $material)
                ->where('id_latihan', $claim->id_latihan)
                ->where('session', $ujianPeserta->session)
                ->first();

            $steps += $logs->steps;
            $timeTotal += $logs->times;

            $this->evaluateTaskorMission($tasks, $logs->steps, $logs->times, UserTask::class, 'task', $ujianPeserta->user_id);
            if (!$ujian->battle_exam) {
                array_push($points, $this->calculateXp($logs, $stepRules, $timeRules, $pointMax, $pointMid, $pointMin));
                $xpPoint += $this->calculateXp($logs, $stepRules, $timeRules, $pointMax, $pointMid, $pointMin);
            } else {
                $point += $this->calculateBattlePoint($logs, $pointRules);
            }
        }

        $star = $this->calculateStar($point, $claims->count());
        $this->evaluateTaskOrMission($missions, $steps, $timeTotal, UserMission::class, 'mission', $ujianPeserta->user_id);

        $achievement = AchievementMaterial::create([
            'user_id' => $ujianPeserta->user_id,
            'ujian_id' => $ujianPeserta->ujian_id,
            'material_id' => $material,
            'session' => $ujianPeserta->session,
            'xp_point' => $xpPoint,
            'point' => $point / max($claims->count(), 1),
            'star' => $star,
            'steps' => $steps,
            'time_total' => $timeTotal,
        ]);

        if (!$bestAchievement) {
            $profile->increment('current_xp', $achievement->xp_point);
            $profile->increment('star', $achievement->star);
        } else if ($bestAchievement->xp_point < $achievement->xp_point || $bestAchievement->point < $achievement->point) {
            $profile->current_xp = $profile->current_xp - $bestAchievement->xp_point + $achievement->xp_point;
            $profile->star = $profile->star - $bestAchievement->star + $achievement->star;
        }

        $this->starBadgeCheck($profile);

        return $ujian->battle_exam;
    }

    private function calculateXp($logs, $stepRules, $timeRules, $max, $mid, $min)
    {
        $xpPoint = 0;

        if ($logs->steps !== 0 && $logs->times !== 0) {
            if ($stepRules->median() >= $logs->steps && $timeRules->median() >= $logs->times) {
                $xpPoint += $max;
            } else if (($stepRules->median() < $logs->steps && $stepRules->max() >= $logs->steps) && ($timeRules->median() < $logs->times && $timeRules->max() >= $logs->times)) {
                $xpPoint += $mid;
            } else {
                $xpPoint += $min;
            }
        }

        return $xpPoint;
    }

    private function calculateBattlePoint($logs, $pointRules)
    {
        $points = 0;
        if ($logs->steps == 0 && $logs->times == 0) {
            return 0;
        }

        foreach ($pointRules as $rule) {
            $logValue = $rule->type === 'steps' ? $logs->steps : $logs->times;
            if ($this->evaluateCondition($logValue, $rule->operator, $rule->requirements_value)) {
                $points += $rule->point;
            }
        }
        return $points;
    }

    private function calculateStar($point, $claimCount)
    {
        if ($claimCount == 0)
            return 0;

        $avgPoint = $point / $claimCount;
        if ($avgPoint >= 17) {
            $star = 3;
        } else if ($avgPoint >= 14) {
            $star = 2.5;
        } else if ($avgPoint >= 11) {
            $star = 2;
        } else if ($avgPoint >= 8) {
            $star = 1.5;
        } else if ($avgPoint >= 5) {
            $star = 1;
        } else if ($avgPoint >= 3) {
            $star = 0.5;
        } else if ($avgPoint < 3) {
            $star = 0;
        }

        return $star;
    }

    private function evaluateTaskOrMission($datas, $steps, $timeTotal, $userModelClass, $relationColumn, $authId)
    {
        foreach ($datas as $data) {
            $achieved = false;
            $badge = '';

            if (preg_match('/(\d+)\s?(seconds?|steps?|detik|langkah)/i', trim($data->{$relationColumn . '_description'}), $matches)) {
                $unit = strtolower($matches[2] ?? '');

                if (in_array($unit, ['seconds', 'detik']) && $timeTotal < (int) $matches[1]) {
                    $achieved = true;
                    $badge = 'time';
                } elseif (in_array($unit, ['steps', 'langkah']) && $steps < (int) $matches[1]) {
                    $achieved = true;
                    $badge = 'step';
                }
            }

            if ($achieved) {
                $userModelClass::updateOrCreate(
                    ['user_id' => $authId, $relationColumn . '_id' => $data->id],
                    ['achieved' => true, 'badge' => $badge]
                );
            }
        }
    }

    private function checkLevelUp(Profile $profile)
    {
        preg_match('/\d+/', $profile->level->level_name, $matches);
        $currentLevel = isset($matches[0]) ? (int) $matches[0] : null;

        if ($currentLevel === null)
            return;

        $allLevels = Level::all();

        $totalRequireXp = $allLevels->filter(function ($level) use ($currentLevel) {
            preg_match('/\d+/', $level->level_name, $m);
            return isset($m[0]) && (int) $m[0] < $currentLevel;
        })->sum('require_xp');

        $remainingXp = $profile->current_xp - $totalRequireXp;

        if ($remainingXp >= $profile->level->require_xp) {
            // Add badge for level
            $badgeLevel = Badge::where('type', 'level')->where('value', $currentLevel)->first();
            if ($badgeLevel) {
                UserBadge::firstOrCreate([
                    'user_id' => $profile->user_id,
                    'badge_id' => $badgeLevel->id,
                ], [
                    'earned_at' => now()->setTimezone('Asia/Jakarta'),
                ]);
            }

            // Naik ke level selanjutnya
            $nextLevel = $allLevels->filter(function ($level) use ($currentLevel) {
                preg_match('/\d+/', $level->level_name, $m);
                return isset($m[0]) && (int) $m[0] > $currentLevel;
            })->sortBy(function ($level) {
                preg_match('/\d+/', $level->level_name, $m);
                return (int) $m[0];
            })->first();

            if ($nextLevel) {
                $profile->update(['level_id' => $nextLevel->id]);
            }
        }
    }

    private function starBadgeCheck($profile)
    {
        $badge = Badge::where('type', 'star')->where('value', '<=', $profile->star)->orderByDesc('value')
            ->first();

        if ($badge) {
            UserBadge::firstOrCreate([
                'user_id' => $profile->user_id,
                'badge_id' => $badge->id,
            ], [
                'earned_at' => now()->setTimezone('Asia/Jakarta'),
            ]);
        }
    }

    private function evaluateCondition($value, $operator, $requirement)
    {
        switch ($operator) {
            case '<':
                return $value < $requirement;
            case '<=':
                return $value <= $requirement;
            case '>':
                return $value > $requirement;
            case '>=':
                return $value >= $requirement;
            default:
                return false;
        }
    }

    private function getViatMapKategoriAssoc(): array
    {
        return KategoriPeserta::all()
            ->mapWithKeys(function ($item) {
                return [
                    $item->nama => [
                        'id' => $item->id,
                        'step' => (int) $item->step,
                        'waktu' => (int) $item->waktu,
                        'poin' => (int) $item->poin,
                    ],
                ];
            })
            ->toArray();
    }

    private function getViatMapClaimQuery($materialIds, array $formats = [Claims::FORMAT_DEFAULT])
    {
        $formats = collect($formats)
            ->filter()
            ->map(function ($format) {
                return strtolower(trim((string) $format));
            })
            ->unique()
            ->values();

        $query = Claims::whereIn('id_material', $materialIds)
            ->whereRaw('claims.id = (SELECT MIN(c2.id) FROM claims c2 WHERE c2.id_latihan = claims.id_latihan AND COALESCE(c2.format_type, "default") = COALESCE(claims.format_type, "default") AND c2.deleted_at IS NULL)')
            ->whereNull('deleted_at');

        if ($formats->isNotEmpty()) {
            $query->where(function ($builder) use ($formats) {
                foreach ($formats as $format) {
                    if ($format === Claims::FORMAT_DEFAULT) {
                        $builder->orWhere(function ($defaultQuery) {
                            $defaultQuery->whereNull('format_type')
                                ->orWhere('format_type', Claims::FORMAT_DEFAULT);
                        });
                    } else {
                        $builder->orWhere('format_type', $format);
                    }
                }
            });
        }

        return $query;
    }

    private function getViatMapClaims($materialIds, array $formats = [Claims::FORMAT_DEFAULT])
    {
        return $this->getViatMapClaimQuery($materialIds, $formats)
            ->orderByRaw("CASE WHEN COALESCE(format_type, 'default') = 'default' THEN 1 WHEN format_type = 'normal' THEN 2 WHEN format_type = 'ideal' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();
    }

    private function getViatMapQuestionStats(string $email, int $session, int $idLesson, int $idMaterial, int $idLatihan): array
    {
        $steps = DB::table('log')
            ->where('email', $email)
            ->where('id_lesson', $idLesson)
            ->where('id_material', $idMaterial)
            ->where('id_latihan', $idLatihan)
            ->where('session', $session)
            ->where('is_confirm', 0)
            ->count();

        $logData = DB::table('log')
            ->where('email', $email)
            ->where('id_lesson', $idLesson)
            ->where('id_material', $idMaterial)
            ->where('session', $session)
            ->where('id_latihan', $idLatihan)
            ->orderBy('id')
            ->get();

        $totalTime = 0;
        $lastTime = null;

        foreach ($logData as $index => $log) {
            if (!is_null($lastTime) && $log->time < $lastTime) {
                $totalTime += $logData[$index - 1]->time;
            }
            $lastTime = $log->time;
        }

        if ($logData->count() > 0) {
            $totalTime += $logData->last()->time;
        }

        return [
            'steps' => (int) $steps,
            'time' => (int) $totalTime,
            'has_data' => $logData->isNotEmpty(),
        ];
    }

    private function hasCompletedViatMapQuestionsForFormats(UjianPeserta $ujianPeserta, $materialIds, array $formats): bool
    {
        if ($materialIds->isEmpty()) {
            return true;
        }

        $expectedClaimsQuery = $this->getViatMapClaimQuery($materialIds, $formats);
        $expectedClaimIds = $expectedClaimsQuery->pluck('id')->unique()->values();
        $expectedIdLatihan = $expectedClaimsQuery->pluck('id_latihan')->unique()->values();

        if ($expectedClaimIds->isEmpty()) {
            return true;
        }

        // Count completion by latihan to avoid false negative when stored claims_id
        // differs from the MIN(claim id) picked by expected query.
        $answeredLatihanCount = UjianPesertaJawaban::join('claims', 'claims.id', '=', 'ujian_peserta_jawaban.claims_id')
            ->where('ujian_peserta_jawaban.id_ujian_peserta', $ujianPeserta->id)
            ->where('ujian_user_id', $ujianPeserta->user_id)
            ->where('session', $ujianPeserta->session)
            ->whereIn('ujian_peserta_jawaban.id_material', $materialIds)
            ->whereIn('claims.id_latihan', $expectedIdLatihan)
            ->distinct('claims.id_latihan')
            ->count('claims.id_latihan');

        if ($answeredLatihanCount > 0) {
            return $answeredLatihanCount >= $expectedIdLatihan->count();
        }

        $userEmail = User::where('id', $ujianPeserta->user_id)->value('email');
        if (!$userEmail) {
            return false;
        }

        $latestLogsByLatihan = Log::whereIn('id_latihan', $expectedIdLatihan)
            ->whereIn('id_material', $materialIds)
            ->where('email', $userEmail)
            ->where('session', $ujianPeserta->session)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->groupBy('id_latihan')
            ->map(function ($rows) {
                return $rows->first();
            });

        $confirmedCount = $latestLogsByLatihan->filter(function ($log) {
            $confirmValue = strtolower(trim((string) ($log->confirm ?? '')));
            $isConfirmFlag = isset($log->is_confirm) && ((int) $log->is_confirm === 1 || $log->is_confirm === true || $log->is_confirm === '1');
            return $isConfirmFlag || in_array($confirmValue, ['true', '1', 'yes'], true);
        })->count();

        return $confirmedCount >= $expectedIdLatihan->count();
    }

    private function determineAdaptiveFollowUpFormat(UjianPeserta $ujianPeserta, $materialIds, array $kategoriAssoc): ?string
    {
        if (!$this->hasCompletedViatMapQuestionsForFormats($ujianPeserta, $materialIds, [Claims::FORMAT_DEFAULT])) {
            return null;
        }

        $defaultClaims = $this->getViatMapClaims($materialIds, [Claims::FORMAT_DEFAULT]);
        if ($defaultClaims->isEmpty()) {
            return null;
        }

        $userEmail = User::where('id', $ujianPeserta->user_id)->value('email');
        if (!$userEmail) {
            return null;
        }

        $totalSteps = 0;
        $totalTime = 0;
        $count = 0;

        foreach ($defaultClaims as $claim) {
            $stats = $this->getViatMapQuestionStats(
                $userEmail,
                (int) $ujianPeserta->session,
                (int) $claim->id_lesson,
                (int) $claim->id_material,
                (int) $claim->id_latihan
            );

            if (!$stats['has_data']) {
                continue;
            }

            $totalSteps += $stats['steps'];
            $totalTime += $stats['time'];
            $count++;
        }

        if ($count === 0) {
            return null;
        }

        $averageStep = (int) round($totalSteps / $count);
        $averageTime = (int) round($totalTime / $count);

        if (
            $averageStep <= $kategoriAssoc['Ideal']['step'] &&
            $averageTime <= $kategoriAssoc['Ideal']['waktu']
        ) {
            return Claims::FORMAT_IDEAL;
        }

        // For Normal category we want averages to be within the Normal thresholds (<=),
        // not >= which was inverted. Use <= comparisons so participants with
        // average step/time less or equal to Normal thresholds are classified as Normal
        // (unless they already matched Ideal above).
        if (
            $averageStep <= $kategoriAssoc['Normal']['step'] &&
            $averageTime <= $kategoriAssoc['Normal']['waktu']
        ) {
            return Claims::FORMAT_NORMAL;
        }

        return null;
    }

    private function getViatMapQuestionPlan(UjianPeserta $ujianPeserta, Ujian $ujian): array
    {
        $materialIds = UjianSoal::where('ujian_id', $ujianPeserta->ujian_id)->pluck('id_material');
        $kategoriAssoc = $this->getViatMapKategoriAssoc();
        $activeFormats = [Claims::FORMAT_DEFAULT];
        $followUpFormat = null;

        if ((string) $ujian->adaptive_learning === '1' && $this->hasCompletedViatMapQuestionsForFormats($ujianPeserta, $materialIds, [Claims::FORMAT_DEFAULT])) {
            $followUpFormat = $this->determineAdaptiveFollowUpFormat($ujianPeserta, $materialIds, $kategoriAssoc);

            if ($followUpFormat) {
                $activeFormats[] = $followUpFormat;
            }
        }

        return [$materialIds, $kategoriAssoc, array_values(array_unique($activeFormats)), $followUpFormat];
    }

    public function getAdaptiveOptions(Request $request)
    {
        $idUjianPeserta = request('idUjianPeserta');
        $idSoal = request('idSoal');
        // dd($idSoal);

        // Ambil data dari tabel ujian_peserta berdasarkan idUjianPeserta
        $ujianPeserta = DB::table('ujian_peserta')
            ->where('id', $idUjianPeserta)
            ->select('ujian_id', 'session', 'user_id')
            ->first(); // Ambil 1 data saja

        // Cek apakah ujianPeserta ditemukan
        if (!$ujianPeserta) {
            return response()->json(['error' => 'Data ujian peserta tidak ditemukan'], 404);
        }

        // Ambil data dari tabel soal berdasarkan idSoal
        $soal = DB::table('claims')
            ->where('id_latihan', $idSoal)
            ->where('id_lesson', '>', 0)
            ->select('id_material', 'id_lesson', 'id_latihan', 'format_type')
            ->first(); // Ambil 1 data saja

        // Cek apakah soal ditemukan
        if (!$soal) {
            return response()->json(['error' => 'Data soal tidak ditemukan'], 404);
        }

        // Ambil email user berdasarkan user_id dari ujian_peserta
        $email = DB::table('users')
            ->where('id', $ujianPeserta->user_id)
            ->select('email')
            ->first();

        // Cek apakah email ditemukan
        if (!$email) {
            return response()->json(['error' => 'Email user tidak ditemukan'], 404);
        }

        // Ambil jumlah langkah dari tabel log
        $steps = DB::table('log')
            ->where('email', $email->email)
            ->where('id_lesson', $soal->id_lesson)
            ->where('id_material', $soal->id_material)
            ->where('session', $ujianPeserta->session)
            ->where('id_latihan', $soal->id_latihan)
            ->where('is_confirm', 0)
            ->count();

        $is_confirm = DB::table('log')
            ->where('email', $email->email)
            ->where('id_lesson', $soal->id_lesson)
            ->where('id_material', $soal->id_material)
            ->where('session', $ujianPeserta->session)
            ->where('id_latihan', $soal->id_latihan)
            ->where('is_confirm', 1)
            ->count();

        // Ambil waktu dari request
        $timeString = request('timer');
        $timeParts = explode(':', $timeString);
        $time = 0;

        if (count($timeParts) == 3) {
            $hours = intval($timeParts[0]);
            $minutes = intval($timeParts[1]);
            $seconds = intval($timeParts[2]);
            $time = $hours * 3600 + $minutes * 60 + $seconds;
        } elseif (count($timeParts) == 1) {
            $time = intval($timeParts[0]);
        }

        // Gunakan waktu yang tampil di UI sebagai sumber utama supaya keputusan
        // adaptive tidak bergeser 1 detik saat request dikirim tepat di batas.
        // `seconds` live hanya jadi fallback jika `timer` tidak valid.
        $liveTime = request('time');
        if (!count($timeParts) && is_numeric($liveTime)) {
            $time = (int) $liveTime;
        }

        // Ambil data kategori peserta
        $ambil_kategori_pesertas = KategoriPeserta::all();
        $kategoriAssoc = $ambil_kategori_pesertas->mapWithKeys(function ($item) {
            return [
                $item->nama => [ // Gunakan nama kategori sebagai key
                    'id' => $item->id,
                    'step' => $item->step,
                    'waktu' => $item->waktu,
                    'poin' => $item->poin,
                ]
            ];
        })->toArray();

        // Pastikan semua kategori ada sebelum digunakan
        $kategoriKeys = ['Ideal', 'Normal', 'Gaming', 'Struggling'];
        foreach ($kategoriKeys as $key) {
            if (!isset($kategoriAssoc[$key])) {
                return response()->json(['error' => "Kategori '$key' tidak ditemukan"], 500);
            }
        }

        // Fungsi untuk menentukan opsi jawaban
        function tentukanOpsiJawaban($steps, $time, $kategoriAssoc, $formatType)
        {
            // Konsisten dengan aturan adaptive: lebih kecil step/time = lebih baik.
            // Ideal dan Normal: peserta dianggap memenuhi kategori ketika
            // both step <= threshold AND time <= threshold.
            if ($formatType === 'normal' || $formatType === 'ideal') {
                $ruleKey = ucfirst($formatType);
                $rule = $kategoriAssoc[$ruleKey] ?? null;

                if (!$rule) {
                    return ['opsi' => 5, 'poin' => $kategoriAssoc['Normal']['poin'], 'hasil_kategori' => 'Normal'];
                }

                // Jika peserta berada di atau lebih baik dari ambang batas,
                // kurangi jumlah opsi (menandakan kemampuan lebih tinggi).
                $shouldReduce = ($steps <= $rule['step']) && ($time <= $rule['waktu']);

                return [
                    'opsi' => $shouldReduce ? 4 : 5,
                    'poin' => $rule['poin'],
                    'hasil_kategori' => $ruleKey,
                ];
            }

            // Untuk format default/quick-check, tentukan kategori berdasarkan
            // urutan prioritas: Ideal -> Normal -> Gaming -> Struggling -> Default(Normal)
            if (($steps <= $kategoriAssoc['Ideal']['step']) && ($time <= $kategoriAssoc['Ideal']['waktu'])) {
                return ['opsi' => 3, 'poin' => $kategoriAssoc['Ideal']['poin'], 'hasil_kategori' => 'Ideal'];
            }

            if (($steps >= $kategoriAssoc['Normal']['step']) && ($time >= $kategoriAssoc['Normal']['waktu'])) {
                return ['opsi' => 3, 'poin' => $kategoriAssoc['Normal']['poin'], 'hasil_kategori' => 'Normal'];
            }

            if (($steps >= $kategoriAssoc['Gaming']['step']) && ($time <= $kategoriAssoc['Gaming']['waktu'])) {
                return ['opsi' => 4, 'poin' => $kategoriAssoc['Gaming']['poin'], 'hasil_kategori' => 'Gaming'];
            }

            if (($steps <= $kategoriAssoc['Struggling']['step']) && ($time >= $kategoriAssoc['Struggling']['waktu'])) {
                return ['opsi' => 2, 'poin' => $kategoriAssoc['Struggling']['poin'], 'hasil_kategori' => 'Struggling'];
            }

            return ['opsi' => 3, 'poin' => $kategoriAssoc['Normal']['poin'], 'hasil_kategori' => 'Normal'];
        }

        // Tentukan jumlah opsi jawaban
        $formatType = $soal->format_type ?? 'default';
        $opsiJawaban = tentukanOpsiJawaban($steps, $time, $kategoriAssoc, $formatType);
        // dd($steps, $time, $opsiJawaban);

        // Hasil akhir
        return response()->json([
            'email' => $email->email,
            'ujian_id' => $ujianPeserta->ujian_id,
            'session' => $ujianPeserta->session,
            'id_lesson' => $soal->id_lesson,
            'id_material' => $soal->id_material,
            'id_latihan' => $soal->id_latihan,
            'format_type' => $formatType,
            'opsiJawaban' => $opsiJawaban,
            'steps' => $steps,
            'time' => $time,
            'hasil_kategori' => $opsiJawaban['hasil_kategori'],
            'poin' => $opsiJawaban['poin'],
            'al_true' => 1,
            'kategori' => [
                'ideal' => [
                    'step' => $kategoriAssoc['Ideal']['step'],
                    'waktu' => $kategoriAssoc['Ideal']['waktu'],
                ],
                'normal' => [
                    'step' => $kategoriAssoc['Normal']['step'],
                    'waktu' => $kategoriAssoc['Normal']['waktu'],
                ],
                'gaming' => [
                    'step' => $kategoriAssoc['Gaming']['step'],
                    'waktu' => $kategoriAssoc['Gaming']['waktu'],
                ],
                'struggling' => [
                    'step' => $kategoriAssoc['Struggling']['step'],
                    'waktu' => $kategoriAssoc['Struggling']['waktu'],
                ],
            ],
        ]);
    }

    public function analysisViatMap(\Illuminate\Http\Request $request, $idUjianPeserta)
    {
        $data['menu_aktif'] = "peserta.ujian";
        $idUser = Auth::user()->id;
        $userEmail = Auth::user()->email;

        // Get ujian peserta data
        $ujianPeserta = UjianPeserta::with('user')->where('id', $idUjianPeserta)->first();
        if (!$ujianPeserta || $ujianPeserta->user_id != $idUser) {
            return redirect()->route('peserta.ujian.index')->with('notif', '<div class="alert alert-danger">Akses ditolak!</div>');
        }

        $getData = Ujian::whereId($ujianPeserta->ujian_id)->first();
        $opsiAL = (string) ($getData->adaptive_learning ?? '0');
        $data['data'] = $getData;
        $data['idUjianPeserta'] = $idUjianPeserta;
        [$materialIds, $kategoriData, $activeFormats] = $this->getViatMapQuestionPlan($ujianPeserta, $getData);

        // For participants, only show their own class and session
        $data['kelass'] = collect([$ujianPeserta->user->level ?? '']);
        $data['sesis'] = collect([$ujianPeserta->session ?? '']);
        $data['kelas'] = $ujianPeserta->user->level ?? '';
        $data['sesi'] = $ujianPeserta->session ?? '';

        // Get soal ujian
        $soalUjian = UjianSoal::where('ujian_id', $ujianPeserta->ujian_id)
            ->with(['materials'])
            ->get();

        $claims = $this->getViatMapClaims($materialIds, $activeFormats);

        $idLatihanArray = [];
        foreach ($claims as $item) {
            if (isset($item->id_latihan)) {
                $idLatihanArray[] = $item->id_latihan;
            }
        }

        // Get logs only for participant's session and class
        $filteredPeserta = UjianPeserta::with('user')
            ->where('ujian_id', $ujianPeserta->ujian_id)
            ->where('session', $ujianPeserta->session)
            ->whereHas('user', function ($query) use ($ujianPeserta) {
                $query->where('level', $ujianPeserta->user->level);
            })
            ->get();

        $emails = $filteredPeserta->pluck('user.email')->filter()->unique();

        $dataLog = Log::whereIn('id_latihan', $idLatihanArray)
            ->where('session', $ujianPeserta->session)
            ->whereIn('email', $emails)
            ->get();

        // Count warrants and grounds (split current user vs others)
        $warrantCount = [];
        $groundCount = [];
        $claimCount = [];
        $warrantMyCount = [];
        $groundMyCount = [];
        $claimMyCount = [];
        $warrantOtherEmails = [];
        $groundOtherEmails = [];
        $claimOtherEmails = [];

        $normalizeChoiceKey = function ($rawChoiceId, $fallbackType = null) {
            if (!is_string($rawChoiceId)) {
                return null;
            }

            $value = trim($rawChoiceId);
            if ($value === '' || strtolower($value) === 'null') {
                return null;
            }

            if (preg_match('/^(ground|warrant|claim)_choice_(\d+)$/i', $value, $matches)) {
                return strtolower($matches[1]) . '_choice_' . $matches[2];
            }

            if ($fallbackType !== null && preg_match('/(\d+)$/', $value, $matches)) {
                return strtolower($fallbackType) . '_choice_' . $matches[1];
            }

            return null;
        };

        foreach ($dataLog as $log) {
            if (isset($log->warrant) && ($log->action_type === 'drop_warrant' || $log->action_type === null)) {
                $warrantKey = $normalizeChoiceKey($log->warrant, 'warrant');

                if ($warrantKey !== null) {
                    if (!isset($warrantCount[$warrantKey])) {
                        $warrantCount[$warrantKey] = 0;
                        $warrantMyCount[$warrantKey] = 0;
                        $warrantOtherEmails[$warrantKey] = [];
                    }
                    $warrantCount[$warrantKey]++;
                    if ($log->email === $userEmail) {
                        $warrantMyCount[$warrantKey]++;
                    } else {
                        $warrantOtherEmails[$warrantKey][$log->email] = true;
                    }
                }
            }

            if (isset($log->ground) && ($log->action_type === 'drop_ground' || $log->action_type === null)) {
                $groundKey = $normalizeChoiceKey($log->ground, 'ground');

                if ($groundKey !== null) {
                    if (!isset($groundCount[$groundKey])) {
                        $groundCount[$groundKey] = 0;
                        $groundMyCount[$groundKey] = 0;
                        $groundOtherEmails[$groundKey] = [];
                    }
                    $groundCount[$groundKey]++;
                    if ($log->email === $userEmail) {
                        $groundMyCount[$groundKey]++;
                    } else {
                        $groundOtherEmails[$groundKey][$log->email] = true;
                    }
                }
            }

            if (isset($log->claim) && ($log->action_type === 'drop_claim' || $log->action_type === null)) {
                $claimKey = $normalizeChoiceKey($log->claim, 'claim');

                if ($claimKey !== null) {
                    if (!isset($claimCount[$claimKey])) {
                        $claimCount[$claimKey] = 0;
                        $claimMyCount[$claimKey] = 0;
                        $claimOtherEmails[$claimKey] = [];
                    }
                    $claimCount[$claimKey]++;
                    if ($log->email === $userEmail) {
                        $claimMyCount[$claimKey]++;
                    } else {
                        $claimOtherEmails[$claimKey][$log->email] = true;
                    }
                }
            }
        }

        $groundData = DB::table('grounds')
            ->whereIn('id_latihan', $idLatihanArray)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $warrantData = DB::table('warrants')
            ->whereIn('id_latihan', $idLatihanArray)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get();

        $claimOptionData = DB::table('claims')
            ->whereIn('id_latihan', $idLatihanArray)
            ->where('id_lesson', 0)
            ->orderBy('id_latihan', 'asc')
            ->orderBy('id', 'asc')
            ->whereNull('deleted_at')
            ->get()
            ->groupBy('id_latihan');

        $feedbackData = DB::table('feedback')
            ->whereIn('id_latihan', $idLatihanArray)
            ->whereNull('deleted_at')
            ->get();

        $bacaanData = DB::table('bacaan')->whereIn('id_latihan', $idLatihanArray)->get();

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
            $groundItems = $groundData->where('id_latihan', $claimData->id_latihan)->values();
            $warrantItems = $warrantData->where('id_latihan', $claimData->id_latihan)->values();
            $claimItems = $claimOptionData->get($claimData->id_latihan, collect())->values();
            $rowCount = max($groundItems->count(), $warrantItems->count());

            $buildReflectionOption = function ($id, $text, $isKunci, $sourceType) use ($warrantCount, $groundCount, $claimCount, $warrantMyCount, $groundMyCount, $claimMyCount, $warrantOtherEmails, $groundOtherEmails, $claimOtherEmails) {
                $choiceId = $sourceType . '_choice_' . $id;

                $wCountValue = $warrantCount[$choiceId] ?? 0;
                $gCountValue = $groundCount[$choiceId] ?? 0;
                $cCountValue = $claimCount[$choiceId] ?? 0;

                $wEmailCount = count($warrantOtherEmails[$choiceId] ?? []) + (($warrantMyCount[$choiceId] ?? 0) > 0 ? 1 : 0);
                $gEmailCount = count($groundOtherEmails[$choiceId] ?? []) + (($groundMyCount[$choiceId] ?? 0) > 0 ? 1 : 0);
                $cEmailCount = count($claimOtherEmails[$choiceId] ?? []) + (($claimMyCount[$choiceId] ?? 0) > 0 ? 1 : 0);

                return [
                    'id' => $id,
                    'sourceType' => $sourceType,
                    'text' => $text,
                    'is_correct' => (int) $isKunci,
                    'warrantCount' => $wCountValue,
                    'warrantMyCount' => $warrantMyCount[$choiceId] ?? 0,
                    'warrantOtherCount' => count($warrantOtherEmails[$choiceId] ?? []),
                    'warrantEmailCount' => $wEmailCount,
                    'warrantAvg' => $wEmailCount > 0 ? (int) round($wCountValue / $wEmailCount) : 0,
                    'groundCount' => $gCountValue,
                    'groundMyCount' => $groundMyCount[$choiceId] ?? 0,
                    'groundOtherCount' => count($groundOtherEmails[$choiceId] ?? []),
                    'groundEmailCount' => $gEmailCount,
                    'groundAvg' => $gEmailCount > 0 ? (int) round($gCountValue / $gEmailCount) : 0,
                    'claimCount' => $cCountValue,
                    'claimMyCount' => $claimMyCount[$choiceId] ?? 0,
                    'claimOtherCount' => count($claimOtherEmails[$choiceId] ?? []),
                    'claimEmailCount' => $cEmailCount,
                    'claimAvg' => $cEmailCount > 0 ? (int) round($cCountValue / $cEmailCount) : 0,
                ];
            };

            $normalOptionsOrdered = $groundItems->map(function ($groundOption) use ($buildReflectionOption) {
                return $buildReflectionOption(
                    $groundOption->id,
                    $groundOption->ground,
                    $groundOption->is_correct ?? 0,
                    'ground'
                );
            })->merge($warrantItems->map(function ($warrantOption) use ($buildReflectionOption) {
                return $buildReflectionOption(
                    $warrantOption->id,
                    $warrantOption->warrant,
                    $warrantOption->is_correct ?? 0,
                    'warrant'
                );
            }))->values()->toArray();

            $idealOptionsOrdered = collect($normalOptionsOrdered)->merge($claimItems->map(function ($claimOption) use ($buildReflectionOption) {
                $claimText = trim((string) ($claimOption->claim ?? '')) !== ''
                    ? $claimOption->claim
                    : ($claimOption->feedback ?? '');

                return $buildReflectionOption(
                    $claimOption->id,
                    $claimText,
                    $claimOption->is_correct ?? 0,
                    'claim'
                );
            }))->values()->toArray();

            for ($index = 0; $index < $rowCount; $index++) {
                $groundItem = $groundItems->get($index);
                $warrantItem = $warrantItems->get($index);

                if (!$groundItem && !$warrantItem) {
                    continue;
                }

                $groundIsCorrect = $groundItem && isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = $warrantItem && isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;

                $warrants = $warrantItem ? (is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant]) : [''];
                $grounds = $groundItem ? (is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground]) : [''];
                $readingMaterial = $bacaanData->where('id_lesson', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $warrantId = $warrantItem->id ?? null;
                $groundId = $groundItem->id ?? null;
                $warrantChoiceKey = $warrantId ? ('warrant_choice_' . $warrantId) : null;
                $groundChoiceKey = $groundId ? ('ground_choice_' . $groundId) : null;

                $w_cnt = $warrantChoiceKey ? ($warrantCount[$warrantChoiceKey] ?? 0) : 0;
                $w_ecnt = $warrantChoiceKey ? (count($warrantOtherEmails[$warrantChoiceKey] ?? []) + (($warrantMyCount[$warrantChoiceKey] ?? 0) > 0 ? 1 : 0)) : 0;
                $g_cnt = $groundChoiceKey ? ($groundCount[$groundChoiceKey] ?? 0) : 0;
                $g_ecnt = $groundChoiceKey ? (count($groundOtherEmails[$groundChoiceKey] ?? []) + (($groundMyCount[$groundChoiceKey] ?? 0) > 0 ? 1 : 0)) : 0;

                $claimOptions = $claimItems
                    ->map(function ($claimOption) use ($claimCount, $claimMyCount, $claimOtherEmails) {
                        $claimChoiceKey = 'claim_choice_' . $claimOption->id;
                        $c_cnt = $claimCount[$claimChoiceKey] ?? 0;
                        $c_ecnt = count($claimOtherEmails[$claimChoiceKey] ?? []) + (($claimMyCount[$claimChoiceKey] ?? 0) > 0 ? 1 : 0);

                        return [
                            'id' => $claimOption->id,
                            'text' => trim((string) ($claimOption->claim ?? '')) !== '' ? $claimOption->claim : ($claimOption->feedback ?? ''),
                            'is_correct' => $claimOption->is_correct ?? 0,
                            'claimCount' => $c_cnt,
                            'claimMyCount' => $claimMyCount[$claimChoiceKey] ?? 0,
                            'claimOtherCount' => count($claimOtherEmails[$claimChoiceKey] ?? []),
                            'claimEmailCount' => $c_ecnt,
                            'claimAvg' => $c_ecnt > 0 ? (int) round($c_cnt / $c_ecnt) : 0,
                        ];
                    })
                    ->values()
                    ->toArray();

                $soalDetail = [
                    'opsi' => [
                        'id' => $claimData->id,
                        'format_type' => $claimData->format_type ?? 'default',
                        'ground_id' => $groundId,
                        'warrant_id' => $warrantId,
                        'ground' => $grounds,
                        'warrant' => $warrants,
                        'normal_options' => $normalOptionsOrdered,
                        'ideal_options' => $idealOptionsOrdered,
                        'claim_options' => $claimOptions,
                        'feedback' => [
                            'ground' => $feedbackMap['ground'][$claimData->id_latihan] ?? [],
                            'warrant' => $feedbackMap['warrant'][$claimData->id_latihan] ?? [],
                        ],
                        'isKunci' => ($groundIsCorrect && $warrantIsCorrect) ? 1 : 0,
                        'isKunciGround' => $groundIsCorrect ? 1 : 0,
                        'isKunciWarrant' => $warrantIsCorrect ? 1 : 0,
                        'warrantCount' => $w_cnt,
                        'groundCount' => $g_cnt,
                        'warrantMyCount' => $warrantChoiceKey ? ($warrantMyCount[$warrantChoiceKey] ?? 0) : 0,
                        'groundMyCount' => $groundChoiceKey ? ($groundMyCount[$groundChoiceKey] ?? 0) : 0,
                        'warrantOtherCount' => $warrantChoiceKey ? count($warrantOtherEmails[$warrantChoiceKey] ?? []) : 0,
                        'groundOtherCount' => $groundChoiceKey ? count($groundOtherEmails[$groundChoiceKey] ?? []) : 0,
                        'warrantEmailCount' => $w_ecnt,
                        'groundEmailCount' => $g_ecnt,
                        'warrantAvg' => $w_ecnt > 0 ? (int) round($w_cnt / $w_ecnt) : 0,
                        'groundAvg' => $g_ecnt > 0 ? (int) round($g_cnt / $g_ecnt) : 0,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoal[] = $soalDetail;
            }
        }

        $bacaan = $bacaanData->pluck('soal_bacaan')->toArray();

        $data['dataSoals']     = $tampungSoal;
        $data['bacaanSoal']    = !empty($bacaan) ? $bacaan : null;
        $data['noSoal']        = 0;
        // Pass the post-analysis landing URL stored by selesai() so finishAnalysis()
        // can redirect without calling selesai again.
        $data['finalRedirect'] = session('analysis_done_redirect', route('peserta.ujian.index'));

        return view('page.peserta.ujian.analys_viat_map', $data);
    }

    /**
     * Student Monitoring page â€“ shown after each correct answer when "analysis" is checked.
     * Displays per-option attempt stats: X (this student) : Y (class average).
     *
     * Route: peserta/ujian/monitoring/{idUjianPeserta}/{noSoal}  (noSoal = 0-indexed)
     */
    public function monitoringViatMap(\Illuminate\Http\Request $request, $idUjianPeserta, $noSoal)
    {
        $idUser    = Auth::user();
        $userEmail = $idUser->email;

        $ujianPeserta = UjianPeserta::with('user')->where('id', $idUjianPeserta)->first();
        if (!$ujianPeserta || $ujianPeserta->user_id != $idUser->id) {
            return redirect()->route('peserta.ujian.index');
        }

        $getData = Ujian::findOrFail($ujianPeserta->ujian_id);
        $opsiAL  = (string) ($getData->adaptive_learning ?? '0');
        [$materialIds, $kategoriData, $activeFormats] = $this->getViatMapQuestionPlan($ujianPeserta, $getData);

        // â”€â”€ Get ordered claim list (same query as soalViatmap) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $claims = $this->getViatMapClaims($materialIds, $activeFormats);

        $totalSoal = $claims->count();
        $noSoal    = (int) $noSoal;

        if ($noSoal < 0 || $noSoal >= $totalSoal) {
            return redirect()->route('peserta.ujian.index');
        }

        $claim     = $claims->values()->get($noSoal);
        $idLatihan = $claim->id_latihan;

        // â”€â”€ Peers in same ujian / kelas / session â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $filteredPeserta = UjianPeserta::with('user')
            ->where('ujian_id', $ujianPeserta->ujian_id)
            ->where('session', $ujianPeserta->session)
            ->whereHas('user', function ($q) use ($ujianPeserta) {
                $q->where('level', $ujianPeserta->user->level ?? '');
            })
            ->get();

        $peerEmails = $filteredPeserta->pluck('user.email')->filter()->unique();
        $totalPeers = $peerEmails->count() ?: 1; // avoid division by zero

        // â”€â”€ Load all logs for this question from all peers in one query â”€â”€â”€â”€â”€
        $allLogs = Log::where('id_latihan', $idLatihan)
            ->where('session', $ujianPeserta->session)
            ->whereIn('email', $peerEmails)
            ->get();

        $formatType = $claim->format_type ?? 'default';

        // â”€â”€ Options â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $grounds  = DB::table('grounds')->where('id_latihan', $idLatihan)->whereNull('deleted_at')->orderBy('id', 'asc')->get();
        $warrants = DB::table('warrants')->where('id_latihan', $idLatihan)->whereNull('deleted_at')->orderBy('id', 'asc')->get();
        $bacaan   = DB::table('bacaan')->where('id_latihan', $idLatihan)->first();
        $idealClaims = DB::table('claims')->where('id_latihan', $idLatihan)->where('id_lesson', 0)->whereNull('deleted_at')->orderBy('id', 'asc')->get();

        // â”€â”€ Pre-calculate counts by sweeping logs once â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $wCount = [];
        $wMy = [];
        $wPeers = [];
        $gCount = [];
        $gMy = [];
        $gPeers = [];
        $cCount = [];
        $cMy = [];
        $cPeers = [];

        $normalizeChoiceKey = function ($rawChoiceId, $fallbackType = null) {
            if (!is_string($rawChoiceId)) {
                return null;
            }

            $value = trim($rawChoiceId);
            if ($value === '' || strtolower($value) === 'null') {
                return null;
            }

            if (preg_match('/^(ground|warrant|claim)_choice_(\d+)$/i', $value, $matches)) {
                return strtolower($matches[1]) . '_choice_' . $matches[2];
            }

            if ($fallbackType !== null && preg_match('/(\d+)$/', $value, $matches)) {
                return strtolower($fallbackType) . '_choice_' . $matches[1];
            }

            return null;
        };

        foreach ($allLogs as $log) {
            // Warrants
            if (isset($log->warrant) && ($log->action_type === 'drop_warrant' || $log->action_type === null)) {
                $choiceId = $normalizeChoiceKey($log->warrant, 'warrant');
                if ($choiceId !== null) {
                    $wCount[$choiceId] = ($wCount[$choiceId] ?? 0) + 1;
                    if ($log->email === $userEmail) $wMy[$choiceId] = ($wMy[$choiceId] ?? 0) + 1;
                    $wPeers[$choiceId][$log->email] = true;
                }
            }
            // Grounds
            if (isset($log->ground) && ($log->action_type === 'drop_ground' || $log->action_type === null)) {
                $choiceId = $normalizeChoiceKey($log->ground, 'ground');
                if ($choiceId !== null) {
                    $gCount[$choiceId] = ($gCount[$choiceId] ?? 0) + 1;
                    if ($log->email === $userEmail) $gMy[$choiceId] = ($gMy[$choiceId] ?? 0) + 1;
                    $gPeers[$choiceId][$log->email] = true;
                }
            }
            // Claims
            if (isset($log->claim) && ($log->action_type === 'drop_claim' || $log->action_type === null)) {
                $choiceId = $normalizeChoiceKey($log->claim, 'claim');
                if ($choiceId !== null) {
                    $cCount[$choiceId] = ($cCount[$choiceId] ?? 0) + 1;
                    if ($log->email === $userEmail) $cMy[$choiceId] = ($cMy[$choiceId] ?? 0) + 1;
                    $cPeers[$choiceId][$log->email] = true;
                }
            }
        }

        $buildOption = function ($id, $text, $isKunci, $sourceType) use ($wCount, $wMy, $wPeers, $gCount, $gMy, $gPeers, $cCount, $cMy, $cPeers) {
            $choiceId = $sourceType . '_choice_' . $id;

            $w_eng = count($wPeers[$choiceId] ?? []);
            $g_eng = count($gPeers[$choiceId] ?? []);
            $c_eng = count($cPeers[$choiceId] ?? []);

            return [
                'id' => $id,
                'sourceType' => $sourceType,
                'text' => $text,
                'is_correct' => $isKunci ? 1 : 0,

                'warrant_my_count' => $wMy[$choiceId] ?? 0,
                'warrant_avg_count' => $w_eng > 0 ? (int) round(($wCount[$choiceId] ?? 0) / $w_eng) : 0,

                'ground_my_count' => $gMy[$choiceId] ?? 0,
                'ground_avg_count' => $g_eng > 0 ? (int) round(($gCount[$choiceId] ?? 0) / $g_eng) : 0,

                'claim_my_count' => $cMy[$choiceId] ?? 0,
                'claim_avg_count' => $c_eng > 0 ? (int) round(($cCount[$choiceId] ?? 0) / $c_eng) : 0,
            ];
        };

        $normalOptions = $grounds->map(function ($g) use ($buildOption) {
            return $buildOption($g->id, $g->ground, $g->is_correct ?? 0, 'ground');
        })->merge($warrants->map(function ($w) use ($buildOption) {
            return $buildOption($w->id, $w->warrant, $w->is_correct ?? 0, 'warrant');
        }))->values()->toArray();

        $idealOptions = collect($normalOptions)->merge($idealClaims->map(function ($c) use ($buildOption) {
            $text = trim((string)($c->claim ?? '')) !== '' ? $c->claim : ($c->feedback ?? '');
            return $buildOption($c->id, $text, $c->is_correct ?? 0, 'claim');
        }))->values()->toArray();

        // Build legacy arrays for 'default' compatibility
        $groundsData = $grounds->map(function ($g) use ($buildOption) {
            $opt = $buildOption($g->id, $g->ground, $g->is_correct ?? 0, 'ground');
            return ['id' => $opt['id'], 'text' => $opt['text'], 'is_correct' => $opt['is_correct'], 'my_count' => $opt['ground_my_count'], 'avg_count' => $opt['ground_avg_count']];
        })->values()->toArray();

        $warrantsData = $warrants->map(function ($w) use ($buildOption) {
            $opt = $buildOption($w->id, $w->warrant, $w->is_correct ?? 0, 'warrant');
            return ['id' => $opt['id'], 'text' => $opt['text'], 'is_correct' => $opt['is_correct'], 'my_count' => $opt['warrant_my_count'], 'avg_count' => $opt['warrant_avg_count']];
        })->values()->toArray();

        $monitoringData = [
            'format_type'    => $formatType,
            'claim'          => $claim->claim,
            'bacaan'         => $bacaan->soal_bacaan ?? null,
            'grounds'        => $groundsData,
            'warrants'       => $warrantsData,
            'normal_options' => $normalOptions,
            'ideal_options'  => $idealOptions,
        ];

        $isLastSoal = ($noSoal === $totalSoal - 1);

        // Back: return to the specific confirmed soal the student came from
        $backUrl = route('peserta.ujian.soalViatmap', $idUjianPeserta) . '?soal=' . $noSoal;
        // Next: resume exam â€” blade JS will open the first unanswered soal
        $nextUrl = route('peserta.ujian.soalViatmap', $idUjianPeserta);

        return view('page.peserta.ujian.monitoring_viat_map', [
            'data'           => $getData,
            'idUjianPeserta' => $idUjianPeserta,
            'noSoal'         => $noSoal,
            'totalSoal'      => $totalSoal,
            'monitoringData' => $monitoringData,
            'backUrl'        => $backUrl,
            'nextUrl'        => $nextUrl,
            'isLastSoal'     => $isLastSoal,
            'menu_aktif'     => 'peserta.ujian',
        ]);
    }

    public function analysisViatMapAjax(\Illuminate\Http\Request $request, $idUjianPeserta, $noSoal)
    {
        $idUser = Auth::user()->id;
        $userEmail = Auth::user()->email;
        $kelas = $request->input('kelas');
        $session = $request->input('session');

        // Get ujian peserta data
        $ujianPeserta = UjianPeserta::with('user')->where('id', $idUjianPeserta)->first();
        if (!$ujianPeserta || $ujianPeserta->user_id != $idUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $getData = Ujian::findOrFail($ujianPeserta->ujian_id);
        [$materialIds, $kategoriData, $activeFormats] = $this->getViatMapQuestionPlan($ujianPeserta, $getData);

        // Get soal ujian
        $soalUjian = UjianSoal::where('ujian_id', $ujianPeserta->ujian_id)
            ->with(['materials'])
            ->get();

        $claims = $this->getViatMapClaims($materialIds, $activeFormats);

        $idLatihanArray = [];
        foreach ($claims as $item) {
            if (isset($item->id_latihan)) {
                $idLatihanArray[] = $item->id_latihan;
            }
        }

        // Get logs based on filters
        $dataLog = Log::whereIn('id_latihan', $idLatihanArray);

        if ($session) {
            $dataLog->where('session', $session);
        }

        if ($kelas) {
            $filteredPeserta = UjianPeserta::with('user')
                ->where('ujian_id', $ujianPeserta->ujian_id)
                ->whereHas('user', function ($query) use ($kelas) {
                    $query->where('level', $kelas);
                })
                ->get();
            $emails = $filteredPeserta->pluck('user.email')->filter()->unique();
            if ($emails->isNotEmpty()) {
                $dataLog->whereIn('email', $emails);
            }
        }

        $dataLog = $dataLog->get();

        // Count warrants and grounds
        $warrantCount = [];
        $groundCount = [];
        $warrantEmailCount = [];
        $groundEmailCount = [];

        foreach ($dataLog as $log) {
            if (isset($log->warrant) && ($log->action_type === 'drop_warrant' || $log->action_type === null)) {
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

            if (isset($log->ground) && ($log->action_type === 'drop_ground' || $log->action_type === null)) {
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

                // Guard against unpaired options (e.g., mismatched seed/data edits)
                // to prevent null property access on $warrantItem.
                if (!$warrantItem) {
                    continue;
                }

                $groundIsCorrect = isset($groundItem->is_correct) && $groundItem->is_correct == 1;
                $warrantIsCorrect = isset($warrantItem->is_correct) && $warrantItem->is_correct == 1;
                $isCorrect = ($groundIsCorrect && $warrantIsCorrect) ? 1 : 0;

                $warrants = is_array($warrantItem->warrant) ? $warrantItem->warrant : [$warrantItem->warrant];
                $grounds = is_array($groundItem->ground) ? $groundItem->ground : [$groundItem->ground];
                $readingMaterial = $bacaanData->where('id_lesson', $claimData->id_latihan)->pluck('soal_bacaan')->first();

                $w_cnt = $warrantCount[$warrantItem->id] ?? 0;
                $w_ecnt = count($warrantEmailCount[$warrantItem->id] ?? []);
                $g_cnt = $groundCount[$groundItem->id] ?? 0;
                $g_ecnt = count($groundEmailCount[$groundItem->id] ?? []);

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
                        'warrantCount' => $w_cnt,
                        'groundCount' => $g_cnt,
                        'warrantEmailCount' => $w_ecnt,
                        'groundEmailCount' => $g_ecnt,
                        'warrantAvg' => $w_ecnt > 0 ? (int) round($w_cnt / $w_ecnt) : 0,
                        'groundAvg' => $g_ecnt > 0 ? (int) round($g_cnt / $g_ecnt) : 0,
                    ],
                    'reading' => $claimData->claim,
                    'bacaanSoal' => $readingMaterial,
                ];

                $tampungSoal[] = $soalDetail;
            }
        }

        $bacaan = $bacaanData->pluck('soal_bacaan')->toArray();

        return response()->json([
            'dataSoals' => $tampungSoal,
            'bacaanSoal' => !empty($bacaan) ? $bacaan : null,
            'kelas' => $kelas,
            'sesi' => $session,
        ]);
    }
}
