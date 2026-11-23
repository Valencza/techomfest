<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\Log;
use App\Models\Materials;
use App\Models\PracticeLog;
use App\Models\Profile;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\UjianSoal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class LeaderboardController extends Controller
{
    //

    public function index()
    {
        $user = User::find(Auth::user()->id);

        $profile = Profile::where('user_id', Auth::user()->id)
            ->with('user', 'level', 'avatar', 'frame')
            ->first();

        $getUjian = UjianPeserta::whereIn('ujian_peserta.type_ujian', ['viat_map', 'battle_exam'])
            ->where('user_id', $user->id)
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->where('ujian.gamification', 1)
            ->orderBy('ujian.created_at', 'desc')
            ->get(['ujian.id as ujian_id', 'ujian.nama_ujian', 'ujian.battle_exam']); // ambil properti yang dibutuhkan

        $getMaterials = [
            'reguler' => [],
            'battle_exam' => [],
        ];

        foreach ($getUjian as $ujian) {
            $idMaterials = UjianSoal::where('ujian_id', $ujian->ujian_id)->pluck('id_material');
            $materials = Materials::whereIn('id', $idMaterials)
                ->pluck('name', 'id')
                ->toArray();

            $key = $ujian->battle_exam === null ? 'reguler' : 'battle_exam';
            $getMaterials[$key] += $materials;
        }

        $data['user'] = $user;
        $data['ujian'] = $getUjian;
        $data['profile'] = $profile;
        $data['materials'] = $getMaterials;
        $data['menu_aktif'] = 'peserta.leaderboard';
        return view('page.peserta.leaderboard.index', $data);
    }

    public function getRank($type, $materialId)
    {
        $user = User::find(Auth::user()->id);

        $ujianQuery = Ujian::where('type_latihan', 0)->where('gamification', 1);

        if ($type !== "generation") {
            $ujianIds = $ujianQuery->whereNull('battle_exam')->pluck('id')->unique();
        } else {
            $ujianIds = $ujianQuery->whereNotNull('battle_exam')->pluck('id')->unique();
        }

        if ($ujianIds->isEmpty()) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        // Ambil data materi dari soal ujian
        $materialIds = $materialId === "all"
            ? UjianSoal::whereIn('ujian_id', $ujianIds)->pluck('id_material')->unique()
            : (array) $materialId;

        // Ambil data student
        $studentIds = UjianPeserta::whereIn('ujian_id', $ujianIds)->pluck('ujian_peserta.user_id')->unique();

        if ($studentIds->isEmpty()) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $studentUsers = User::whereIn('id', $studentIds)->get();

        if (Auth::user()->level !== '3') {
            $studentUsers->where('level', '!=', '3');
        }

        if ($type === "class") {
            $studentUsers = $studentUsers->where('level', $user->level);
        }

        $studentProfiles = Profile::whereIn('user_id', $studentUsers->pluck('id'))->get();

        // Ambil achievement material
        $achievements = AchievementMaterial::whereIn('ujian_id', $ujianIds)
            ->whereIn('material_id', $materialIds)
            ->whereIn('user_id', $studentIds)
            ->get();
        // dd($ujianIds, $materialIds, $studentIds);
        $mergedData = $studentUsers->map(function ($user) use ($achievements, $studentProfiles, $type) {
            $profile = $studentProfiles->firstWhere('user_id', $user->id);
            if (!empty($profile)) {
                if ($profile->avatar_id && !$profile->custom_avatar) {
                    $profileAvatar = $profile->avatar->avatar_picture;
                } elseif (!$profile->avatar_id && $profile->custom_avatar) {
                    $profileAvatar = $profile->custom_avatar;
                }
            }

            $userAchievements = $achievements->where('user_id', $user->id);

            // Kelompokkan berdasarkan kombinasi ujian + material
            $grouped = $userAchievements->groupBy(fn($item) => "{$item->ujian_id}-{$item->material_id}");

            // Ambil achievement tertinggi per group
            $topAchievements = $grouped->map(fn($items) => $items->sortByDesc('xp_point')->first());

            $xpPoint = $type !== "generation"
                ? $topAchievements->sum('xp_point')
                : $topAchievements->sum('point');

            $star = $type === "generation"
                ? $topAchievements->sum('star')
                : 0;

            $steps = $topAchievements->sum('steps');
            $time_total = $topAchievements->sum('time_total');

            $firstAchieve = $topAchievements->first();

            return (object) [
                'id'         => $user->id,
                'name'       => $user->nama,
                'avatar_img' => $profileAvatar ?? null,
                'frame_img' => $profile->frame->frame_picture ?? null,
                'email'      => $user->email,
                'xp_point'   => $xpPoint,
                'star'       => $star,
                'session'    => $firstAchieve->session ?? 0,
                'steps'      => $steps,
                'time_total' => $time_total,
                'level'      => $profile->level->level_name ?? 'level 0',

                // meng-ekstrak angka level
                'level_order'      => isset($profile->level->level_name)
                    ? (int) filter_var($profile->level->level_name, FILTER_SANITIZE_NUMBER_INT) : 0,

                'created_at' => $firstAchieve->created_at ?? null
            ];
        })->sort(function ($a, $b) use ($materialId) {
            if ($materialId === "all") {
                return $b->level_order <=> $a->level_order
                    ?: $b->star <=> $a->star
                    ?: $b->xp_point <=> $a->xp_point
                    ?: $a->session <=> $b->session
                    ?: $a->time_total <=> $b->time_total
                    ?: $a->steps <=> $b->steps;
            }

            return $b->star <=> $a->star
                ?: $b->xp_point <=> $a->xp_point
                ?: $a->session <=> $b->session
                ?: $a->time_total <=> $b->time_total
                ?: $a->steps <=> $b->steps
                ?: $a->created_at <=> $b->created_at;
        })->values();

        $findUserRank = null;
        $dataUserRank = null;
        foreach ($mergedData as $i => $data) {
            if ($data->id === $user->id) {
                $findUserRank = $i + 1;
                $dataUserRank = $data;
                break;
            }
        }
        return response()->json([
            'status' => 'success',
            'data' => $mergedData->toArray(),
            'userRank' => $findUserRank,
            'dataUserRank' => $dataUserRank,
        ]);
    }
}
