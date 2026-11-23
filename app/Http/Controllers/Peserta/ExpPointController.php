<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\Avatar;
use App\Models\Badge;
use App\Models\Frame;
use App\Models\Level;
use App\Models\Mission;
use App\Models\Profile;
use App\Models\Task;
use App\Models\Ujian;
use App\Models\UserBadge;
use App\Models\UserMission;
use App\Models\UserTask;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExpPointController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $badges = Badge::orderBy('type')->orderBy('badge_name')->get();
        $avatars = Avatar::with('level')->orderBy('id_level')->get();
        $frames = Frame::orderBy('require_star')->get();
        $starBadgeMax = Badge::where('type', 'star')->max('value');

        $profile = Profile::where('user_id', $user->id)
            ->with('user', 'level', 'avatar', 'frame')
            ->first();

        $missions = collect();
        $tasks = collect();
        $achievement = collect();
        $achievementHistory = collect();
        $remainingXp = 0;

        if ($profile) {
            $achievementHistory = AchievementMaterial::select("achievement_materials.*", 'ujian.nama_ujian', 'ujian.created_at')
                ->join('ujian', 'achievement_materials.ujian_id', 'ujian.id')
                ->where('user_id', $user->id)
                ->where('ujian.gamification', 1)
                ->whereNull('ujian.battle_exam')
                ->with('material')
                ->orderByDesc('ujian.created_at')
                ->get();

            $achievement = $achievementHistory->groupBy('material_id')->map(fn ($group) => $group->sortByDesc('point')->first());

            // Missions
            $missions = $this->getUserProgress($user->id, Mission::class, UserMission::class, 'mission');

            // tasks
            $tasks = $this->getUserProgress($user->id, Task::class, UserTask::class, 'task');

            if ($profile->current_xp >= 1) {
                $previousLevel = Level::where('id', '<', $profile->level_id)->get();
                $totalRequireXp = $previousLevel->sum('require_xp');
                $remainingXp = $profile->current_xp - $totalRequireXp;
            }
        }

        // User Badges
        $userBadges = UserBadge::select('user_badges.*')
            ->join('badges', 'user_badges.badge_id', 'badges.id')
            ->where('user_id', $user->id)
            ->orderBy('badges.type', 'asc')
            ->orderBy('badges.badge_name', 'asc')
            ->with('badge')
            ->get();

        // Next Level
        $profileLevel = !empty($profile) ? $profile->level_id : 1;
        $nextLevel = Level::where('id', '>', $profileLevel)->first();

        // Battle Exam
        $battleExam = Ujian::where('gamification', 1)
            ->whereNotNull('battle_exam')
            ->join('ujian_soal', 'ujian.id', 'ujian_soal.ujian_id')
            ->join('materials', 'materials.id', 'ujian_soal.id_material')
            ->select('ujian.id', 'materials.name as material_name')
            ->get();

        $materials = $battleExam->pluck('material_name')->unique()->toArray();

        $ujianData = Ujian::select('ujian.id', 'battle_start', 'ujian_peserta.id as id_ujian_peserta')
            ->join('ujian_peserta', 'ujian_peserta.ujian_id', 'ujian.id')
            ->join('ujian_soal', 'ujian_soal.ujian_id', 'ujian.id')
            ->join('materials', 'materials.id', 'ujian_soal.id_material')
            ->whereNotNull('battle_start')
            ->where(function ($query) {
                $query->whereDate('battle_start', Carbon::yesterday()) // overdue
                      ->orWhereDate('battle_start', '>=', Carbon::today()); // still due
            })
            ->whereNull('battle_exam')
            ->whereIn('materials.name', $materials)
            ->where('ujian_peserta.user_id', $user->id)
            ->where('ujian.type_latihan', 0)
            ->where('gamification', 1)
            ->distinct()
            ->get();

        $data['user'] = $user;
        $data['tasks'] = $tasks;
        $data['badges'] = $badges;
        $data['frames'] = $frames;
        $data['avatars'] = $avatars;
        $data['profile'] = $profile;
        $data['missions'] = $missions;
        $data['nextLevel'] = $nextLevel;
        $data['ujianData'] = $ujianData;
        $data['userBadges'] = $userBadges;
        $data['starForBadge'] = $starBadgeMax;
        $data['remainingXp'] = $remainingXp;
        $data['achievements'] = $achievement ?? [];
        $data['achievementHistories'] = $achievementHistory;
        $data['menu_aktif'] = 'peserta.xp-point';
        return view('page.peserta.exp-point.index', $data);
    }

    private function getUserProgress($userId, $modelClass, $userModelClass, $relationColumn)
    {
        $progress = $modelClass::select($relationColumn . 's.*')
            ->join('ujian_soal', 'ujian_soal.id_material', $relationColumn . 's.material_id')
            ->join('ujian_peserta', 'ujian_peserta.ujian_id', 'ujian_soal.ujian_id')
            ->where('ujian_peserta.user_id', $userId)
            ->with('material')
            ->get();

        $userProgress = $userModelClass::where('user_id', $userId)->get();

        return $progress->map(function ($progres) use ($userProgress, $relationColumn) {
            $userProgres = $userProgress->firstWhere($relationColumn . '_id', $progres->id);
            $progres->{'user_' . $relationColumn} = $userProgres->id ?? null;
            $progres->achieved = $userProgres->achieved ?? 0;
            $progres->is_claimed = $userProgres->is_claimed ?? 0;
            $progres->claimed_at = $userProgres->claimed_at ?? null;
            return $progres;
        })->sortBy(function ($progres) {
            return [
                $progres->achieved === 1 && $progres->is_claimed === 0 ? 0 : (
                    $progres->achieved === 0 ? 1 : 2)
            ];
        });
    }

    public function claimed()
    {
        $validatedData = request()->validate([
            'id' => ['required', 'regex:/^(mission|task)-\d+$/']
        ]);

        [$type, $id] = explode('-', $validatedData['id']);

        $userId = Auth::user()->id;
        $findUser = null;
        $badge = null;
        $gift = 0;

        if ($type === 'mission') {
            $findUser = UserMission::findOrFail($id);
            $gift = Mission::findOrFail($findUser->mission_id)->point;
            $badge = $this->claimBadgeIfEligible('mission', $findUser->badge, UserMission::class, $userId);
        } elseif ($type === 'task') {
            $findUser = UserTask::findOrFail($id);
            $gift = Task::findOrFail($findUser->task_id)->point;
            $badge = $this->claimBadgeIfEligible('task', $findUser->badge, UserTask::class, $userId);
        }

        // update is_claimed
        if ($findUser) {
            $findUser->update([
                'is_claimed' => true,
                'claimed_at' => Carbon::now()->setTimezone('Asia/Jakarta'),
            ]);
        }

        $profile = Profile::with('user', 'level')->where('user_id', $userId)->firstOrFail();
        $profile->increment('current_xp', $gift);

        // Level-up check
        $this->checkLevelUp($profile);

        return redirect()->route('peserta.exp-point.index');
    }

    private function claimBadgeIfEligible(string $type, string $badgeName, string $modelClass, int $userId)
    {
        $count = $modelClass::where('user_id', $userId)
            ->where('badge', $badgeName)
            ->count();

        $badge = Badge::where('type', $type)
            ->where('badge_name', 'LIKE', "%{$badgeName}%")
            ->first();

        if ($badge && $count >= $badge->value) {
            UserBadge::firstOrCreate([
                'user_id' => $userId,
                'badge_id' => $badge->id,
            ], [
                'earned_at' => now()->setTimezone('Asia/Jakarta'),
            ]);
        }

        return $badge;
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

    public function avatarUpdate($id)
    {
        $profile = Profile::findOrFail($id);

        if (request()->has('avatar_id')) {
            // Hapus custom avatar  kalau ada
            if ($profile->custom_avatar && file_exists(public_path('assets/img/' . $profile->custom_avatar))) {
                unlink(public_path('assets/img/' . $profile->custom_avatar));
            }

            $profile->avatar_id = request('avatar_id');
            $profile->custom_avatar = null;
            $profile->save();
        }else if (request()->has('avatar_custom')) {
            $avatarData = request('avatar_custom');

            $imageParts = explode(";base64,", $avatarData);
            if (count($imageParts) === 2) {
                $imageBase64 = base64_decode($imageParts[1]);

                // Hapus file lama kalau ada
                if ($profile->custom_avatar && file_exists(public_path('assets/img/' . $profile->custom_avatar))) {
                    unlink(public_path('assets/img/' . $profile->custom_avatar));
                }

                $extension = explode('/', mime_content_type($avatarData))[1] ?? 'png'; // fallback ke png
                $fileName = 'custom_avatar_' . $profile->id . '.' . $extension;

                // Simpan file ke path tujuan
                $path = public_path('assets/img/custom-avatar');

                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }

                file_put_contents($path . '/' . $fileName, $imageBase64);

                // Update profile (misalnya pakai custom_avatar field)
                $profile->custom_avatar = 'custom-avatar/' . $fileName;
                $profile->avatar_id = null;
                $profile->save();
            }
        }else if (request()->has('selected_frame')) {
            $profile->frame_id = request('selected_frame') === "null" ? null : request('selected_frame');
            $profile->save();
        }

        return redirect()->route('peserta.exp-point.index');
    }
}
