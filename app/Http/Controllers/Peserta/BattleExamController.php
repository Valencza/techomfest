<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BattleExamController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $ujianGamifikasi = Ujian::join('ujian_peserta', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_soal', 'ujian.id', 'ujian_soal.ujian_id')
            ->join('materials', 'ujian_soal.id_material', 'materials.id')
            ->where('ujian_peserta.user_id', $user->id)
            ->where('ujian.gamification', 1)
            ->whereNotNull('ujian.battle_start')
            ->select('materials.name', 'battle_start')
            ->distinct()
            ->get();

        $materials = $ujianGamifikasi->pluck('name');

        $battleExam = Ujian::join('ujian_soal', 'ujian.id', 'ujian_soal.ujian_id')
            ->join('materials', 'ujian_soal.id_material', 'materials.id')
            ->where('gamification', 1)
            ->whereNotNull('battle_exam')
            ->whereIn('materials.name', $materials)
            ->select('materials.name')
            ->distinct()
            ->get();

        $pesertaBattleExam = UjianPeserta::select('ujian_peserta.*', 'materials.name as material_name')
            ->join('ujian', 'ujian.id', 'ujian_peserta.ujian_id')
            ->join('ujian_soal', 'ujian.id', 'ujian_soal.ujian_id')
            ->join('materials', 'materials.id', 'ujian_soal.id_material')
            ->whereNotNull('ujian.battle_exam')
            ->where('materials.type_challenge', '!=', 'reguler')
            ->where('ujian_peserta.user_id', $user->id)
            ->get();

            $battleExam->map(function ($exam) use ($ujianGamifikasi, $pesertaBattleExam) {
            $exam->battle_start = $ujianGamifikasi->where('name', $exam->name)->pluck('battle_start')->first();
            $exam->ujian_peserta = $exam->ujian_peserta = $pesertaBattleExam->where('material_name', $exam->name)->first();
        });

        $data['battleExam_material'] = $battleExam;
        $data['menu_aktif'] = 'peserta.battle-exam';
        return view('page.peserta.battle-exam.index', $data);
    }
}
