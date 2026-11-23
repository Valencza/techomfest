<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\PracticeLog;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use Illuminate\Http\Request;

class BattleExamPesertaController extends Controller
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
        $data['menu_aktif'] = "asesor.gamification";

        return view('page.asesor.gamification.battle-exam.peserta', $data);
    }

    public function remove($idUjian, $idUjianPeserta)
    {
        // Hapus practice_logs dulu untuk menghindari foreign key constraint
        PracticeLog::where('id_ujian_peserta', $idUjianPeserta)->delete();
        
        $remove = UjianPeserta::whereId($idUjianPeserta)->delete();
        return redirect()->route('asesor.ujian.peserta.index', $idUjian);
    }
}
