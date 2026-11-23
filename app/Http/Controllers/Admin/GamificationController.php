<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\Log;
use App\Models\Profile;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianSoal;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class GamificationController extends Controller
{
    public function index()
    {
        //

        $data['menu_aktif'] = "admin.gamification";
        return view('page.admin.gamification.index', $data);
    }

    public function leaderboard()
    {
        $type = request('type', 'reguler');
        $search = request('q');
        $perPage = 100;
        $page = request()->get('page', 1);

        $ujianQuery = Ujian::where('type_latihan', 0)
            ->where('gamification', 1);

        if ($type === "reguler") {
            $ujianIds = $ujianQuery->whereNull('battle_exam')->pluck('id')->unique();
        } else {
            $ujianIds = $ujianQuery->where('battle_exam', 'like', '%' . request('type') . '%')->pluck('id')->unique();
        }

        // Ambil ID siswa dari ujian peserta
        $studentIds = UjianPeserta::whereIn('ujian_id', $ujianIds)
            ->pluck('ujian_peserta.user_id') // Pastikan ini kolom yang valid
            ->unique();

        // Ambil data user siswa
        $studentUsers = User::whereIn('id', $studentIds)->get();

        // Ambil data materi dari soal ujian
        $materialsData = UjianSoal::whereIn('ujian_id', $ujianIds)
            ->join('materials', 'materials.id', '=', 'ujian_soal.id_material')
            ->pluck('materials.name', 'materials.id')
            ->toArray();

        // Ambil daftar kelas dari user
        $classesData = $studentUsers->pluck('level', 'level')->unique()->sort()->toArray();

        $data['class'] = $classesData;
        $data['materials'] = $materialsData;
        $data['menu_aktif'] = 'admin.gamification';
        return view('page.admin.gamification.leaderboard', $data);
    }

    public function getRank($challengeType, $materialId, $classId)
    {
        $ujianQuery = Ujian::where('type_latihan', 0)->where('gamification', 1);

        if ($challengeType === "reguler") {
            $ujianIds = $ujianQuery->whereNull('battle_exam')->pluck('id')->unique();
        } else {
            $ujianIds = $ujianQuery->where('battle_exam', 'like', "%{$challengeType}%")->pluck('id')->unique();
        }

        if ($ujianIds->isEmpty()) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        // Ambil data materi dari soal ujian
        $materialIds = $materialId === "all"
            ? UjianSoal::whereIn('ujian_id', $ujianIds)->pluck('id_material')->unique()
            : (array) $materialId;

        if ($materialId !== "all") {
            $ujianIds = UjianSoal::where('id_material', $materialId)->pluck('ujian_id')->unique();
        }

        // Ambil data student
        $studentIds = UjianPeserta::whereIn('ujian_id', $ujianIds)->pluck('ujian_peserta.user_id')->unique();

        if ($studentIds->isEmpty()) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $studentUsers = User::whereIn('id', $studentIds)->get();
        if ($classId !== "all") {
            $studentUsers = $studentUsers->where('level', $classId);
        }

        $studentProfiles = Profile::whereIn('user_id', $studentUsers->pluck('id'))->get();

        // Ambil achievement material
        $achievements = AchievementMaterial::whereIn('ujian_id', $ujianIds)
            ->whereIn('material_id', $materialIds)
            ->whereIn('user_id', $studentIds)
            ->get();

        $mergedData = $studentUsers->map(function ($user) use ($achievements, $studentProfiles, $challengeType) {
            $profile = $studentProfiles->firstWhere('user_id', $user->id);
            $userAchievements = $achievements->where('user_id', $user->id);

            // Kelompokkan berdasarkan kombinasi ujian + material
            $grouped = $userAchievements->groupBy(fn($item) => "{$item->ujian_id}-{$item->material_id}");

            // Ambil achievement tertinggi per group
            $topAchievements = $grouped->map(fn($items) => $items->sortByDesc('xp_point')->first());

            $xpPoint = $challengeType === "reguler"
                ? $topAchievements->sum('xp_point')
                : $topAchievements->sum('point');

            $star = $challengeType !== "reguler"
                ? $topAchievements->sum('star')
                : 0;

            $firstAchieve = $topAchievements->first();

            return (object) [
                'id'         => $user->id,
                'name'       => $user->nama,
                'email'      => $user->email,
                'xp_point'   => $xpPoint,
                'star'       => $star,
                'session'    => $firstAchieve->session ?? 0,
                'steps'      => $firstAchieve->steps ?? 0,
                'time_total' => $firstAchieve->time_total ?? 0,
                'level'      => $profile->level->level_name ?? 'level 0',

                // meng-ekstrak angka level
                'level_order'      => isset($profile->level->level_name)
                    ? (int) filter_var($profile->level->level_name, FILTER_SANITIZE_NUMBER_INT) : 0,

                'created_at' => $firstAchieve->created_at ?? null,
            ];
        })->sort(function ($a, $b) use ($materialId) {
            if ($materialId === "all") {
                return $b->level_order <=> $a->level_order
                    ?: $b->star <=> $a->star
                    ?: $b->xp_point <=> $a->xp_point
                    ?: $a->steps <=> $b->steps
                    ?: $a->time_total <=> $b->time_total
                    ?: $a->session <=> $b->session;
            }

            return $b->star <=> $a->star
                ?: $b->xp_point <=> $a->xp_point
                ?: $a->steps <=> $b->steps
                ?: $a->time_total <=> $b->time_total
                ?: $a->session <=> $b->session
                ?: $a->created_at <=> $b->created_at;
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => $mergedData->toArray(),
        ]);
    }
}
